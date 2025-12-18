<?php

namespace App\Http\Controllers;

use App\Models\Accessibilite;
use App\Models\Article;
use App\Models\Conclusion;
use App\Models\Rythme;
use App\Models\User;
use App\Notifications\NouvelNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ?User $user = null)
    {
        $user = $user ?? auth()->user();

        $query = Article::query()
            ->with(['editeur', 'rythme', 'accessibilite', 'conclusion'])
            ->where(function ($q) use ($user) {
                $q->where('en_ligne', true);

                if ($user) {
                    $q->orWhere(function ($q2) use ($user) {
                        $q2->where('en_ligne', false)
                            ->where('user_id', $user->id);
                    });
                }
            })
            ->latest();

        // Recherche texte (titre + résumé + texte)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                    ->orWhere('resume', 'like', "%{$search}%")
                    ->orWhere('texte', 'like', "%{$search}%");
            });
        }

        // Filtres éventuels
        if ($request->filled('rythme')) {
            $query->where('rythme_id', $request->input('rythme'));
        }

        if ($request->filled('accessibilite')) {
            $query->where('accessibilite_id', $request->input('accessibilite'));
        }

        if ($request->filled('conclusion')) {
            $query->where('conclusion_id', $request->input('conclusion'));
        }

        $articles = $query->get();

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.index', compact('articles', 'rythmes', 'accessibilites', 'conclusions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Article::class);

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.create', compact('rythmes', 'accessibilites', 'conclusions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Article::class);

        $validated = $request->validate([
            'titre'              => 'required|string|max:255',
            'resume'             => 'required|string',
            'texte'              => 'required|string',
            'image'              => 'required|string', // ou 'image' si upload d'image
            'media'              => 'nullable|file|max:54000', // 20 Mo max [web:21][web:22][web:23]
            'en_ligne'           => 'nullable|boolean',
            'rythme_id'          => 'required|exists:rythmes,id',
            'accessibilite_id'   => 'required|exists:accessibilites,id',
            'conclusion_id'      => 'required|exists:conclusions,id',
        ]);

        $audioPath = null;

        if ($request->hasFile('media')) {
            $audioPath = $request->file('media')->store('audios', 'public');
        }

        $article = Article::create([
            'titre'             => $validated['titre'],
            'resume'            => $validated['resume'],
            'texte'             => $validated['texte'],
            'image'             => $validated['image'],
            'media'             => $audioPath, // chemin du fichier audio ou null
            'en_ligne'          => $request->boolean('en_ligne'),
            'nb_vues'           => 0,
            'user_id'           => auth()->id(),
            'rythme_id'         => $validated['rythme_id'],
            'accessibilite_id'  => $validated['accessibilite_id'],
            'conclusion_id'     => $validated['conclusion_id'],
        ]);

        $author    = auth()->user();
        $followers = $author->suiveurs;

        if ($article->en_ligne) {
            foreach ($followers as $follower) {
                $follower->notify(new NouvelNotification($article));
            }
        }

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Article créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        $article->load([
            'editeur',
            'rythme',
            'accessibilite',
            'conclusion',
            'avis.user',
            'likes',
        ]);

        if (!$article->en_ligne && auth()->id() !== $article->user_id) {
            abort(404);
        }

        // Incrémenter à chaque affichage
        $article->increment('nb_vues');

        $currentReaction = null;

        if (auth()->check()) {
            $like = $article->likes
                ->firstWhere('id', auth()->id());

            if (!is_null($like)) {
                $currentReaction = (bool) $like->pivot->nature;
            }
        }

        $likesCount = $article->likes()
            ->wherePivot('nature', true)
            ->count();

        $dislikesCount = $article->likes()
            ->wherePivot('nature', false)
            ->count();

        return view('articles.show', compact(
            'article',
            'currentReaction',
            'likesCount',
            'dislikesCount'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $this->authorize('update', $article);

        $rythmes = Rythme::all();
        $accessibilites = Accessibilite::all();
        $conclusions = Conclusion::all();

        return view('articles.edit', compact('article', 'rythmes', 'accessibilites', 'conclusions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $validated = $request->validate([
            'titre'              => 'required|string|max:255',
            'resume'             => 'required|string',
            'texte'              => 'required|string',
            'image'              => 'required|string',
            'media'              => 'nullable|file|max:54000', // audio optionnel [web:21][web:22]
            'en_ligne'           => 'nullable|boolean',
            'rythme_id'          => 'required|exists:rythmes,id',
            'accessibilite_id'   => 'required|exists:accessibilites,id',
            'conclusion_id'      => 'required|exists:conclusions,id',
        ]);

        $audioPath = $article->media;

        if ($request->hasFile('media')) {
            if ($article->media) {
                Storage::disk('public')->delete($article->media);
            }

            $audioPath = $request->file('media')->store('audios', 'public');
        }

        $article->update([
            'titre'             => $validated['titre'],
            'resume'            => $validated['resume'],
            'texte'             => $validated['texte'],
            'image'             => $validated['image'],
            'media'             => $audioPath,
            'en_ligne'          => $request->boolean('en_ligne'),
            'rythme_id'         => $validated['rythme_id'],
            'accessibilite_id'  => $validated['accessibilite_id'],
            'conclusion_id'     => $validated['conclusion_id'],
        ]);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Article mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        // Supprimer le fichier audio lié si présent
        if ($article->media) {
            Storage::disk('public')->delete($article->media);
        }

        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Article supprimé.');
    }

    public function activate(Article $article)
    {
        $this->authorize('publish', $article);

        $ancienEnLigne = (bool) $article->en_ligne;

        $article->update([
            'en_ligne' => true,
        ]);

        if (!$ancienEnLigne && $article->en_ligne) {

            $author    = $article->editeur ?? $article->user;
            $followers = $author->suiveurs;

            foreach ($followers as $follower) {
                $follower->notify(new NouvelNotification($article));
            }
        }

        return back()->with('success', 'Article activé');
    }

    public function react(Request $request, Article $article)
    {
        $this->authorize('view', $article);

        $data = $request->validate([
            'nature' => ['required', 'in:0,1'],
        ]);

        $user = $request->user();
        $newNature = (bool) $data['nature']; // true = like, false = dislike

        // Cherche une éventuelle réaction existante
        $existing = $user->likes()
            ->where('article_id', $article->id)
            ->first();

        if ($existing) {
            $currentNature = (bool) $existing->pivot->nature;

            if ($currentNature === $newNature) {
                // même bouton recliqué -> on enlève l'avis
                $user->likes()->detach($article->id);
            } else {
                // autre bouton -> on met à jour nature
                $user->likes()->updateExistingPivot($article->id, [
                    'nature' => $newNature,
                ]);
            }
        } else {
            // première réaction
            $user->likes()->attach($article->id, [
                'nature' => $newNature,
            ]);
        }

        return back();
    }


}

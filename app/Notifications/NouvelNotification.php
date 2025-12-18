<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NouvelNotification extends Notification
{
    use Queueable;

    public Article $article;

    public function __construct(Article $article)
    {
        $this->article = $article;
    }


    /**
     * Create a new notification instance.
     */

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $author = $this->article->editeur;

        return (new MailMessage)
            ->subject('Nouvel article publié')
            ->line(($author?->name ?? 'Un utilisateur') . ' a publié un nouvel article.')
            ->line('Titre : ' . $this->article->titre)
            ->action('Voir l’article', route('articles.show', $this->article))
            ->line('Merci d’utiliser notre application !');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $author = $this->article->editeur;

        return [
            'article_id'   => $this->article->id,
            'titre'        => $this->article->titre,
            'resume'       => $this->article->resume,
            'author_id'    => $author?->id,
            'author_name'  => $author?->name,
            'published_at' => $this->article->created_at,
        ];
    }
}

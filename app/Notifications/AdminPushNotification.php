<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class AdminPushNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $body;
    protected $url;
    protected $tag;

    public function __construct($title, $body, $url, $tag = 'layerloop')
    {
        $this->title = $title;
        $this->body = $body;
        $this->url = $url;
        $this->tag = $tag;
    }

    public function via($notifiable)
    {
        return [WebPushChannel::class];
    }

    public function toWebPush($notifiable, $notification)
    {
        return (new WebPushMessage)
            ->title($this->title)
            ->body($this->body)
            ->icon('/images/notification-icon.png')
            ->badge('/images/notification-icon.png')
            ->tag($this->tag)
            ->data([
                'url' => $this->url,
            ])
            ->options([
                'TTL' => 86400,
            ]);
    }
}
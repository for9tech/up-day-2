<?php
trait Formatter {
    public static $uppercase = true;

    public function format($text) {
        $time = date("d.m.Y H:i:s");
        if (self::$uppercase) {
            $text = mb_strtoupper($text);
        }
        return "[{$time}] {$text}";
    }
}

interface Notifiable {
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable {
    use Formatter;

    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient;
    }

    public function log($message) {
        $formatted = $this->format($message);
        echo "{$formatted} | Канал: {$this->getChannel()} | Получатель: {$this->recipient}<br>";
    }

    abstract public function send($message);
}

class EmailNotification extends Notification {
    public function getChannel() {
        return "Email";
    }

    public function send($message) {
        $this->log("Письмо отправлено на {$this->recipient}: {$message}");
    }
}

class SmsNotification extends Notification {
    public function getChannel() {
        return "SMS";
    }

    public function send($message) {
        $this->log("SMS на номер {$this->recipient}: {$message}");
    }
}

class PushNotification extends Notification {
    public function getChannel() {
        return "Push";
    }

    public function send($message) {
        $this->log("Push-уведомление для {$this->recipient}: {$message}");
    }
}

function notifyAll(array $channels, $message) {
    foreach ($channels as $channel) {
        $channel->send($message);
    }
}

$notifications = [
    new EmailNotification("student@university.ru"),
    new SmsNotification("+79991234567"),
    new PushNotification("device_12345")
];

notifyAll($notifications, "Завтра переносится пара по информатике");
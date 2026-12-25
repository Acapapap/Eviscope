<?php

namespace App\Services;

use ZBateson\MailMimeParser\MailMimeParser;
use RuntimeException;

class EmailParserService
{
    public function parse(string $filePath): array
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            throw new RuntimeException('Email evidence file cannot be accessed.');
        }

        $rawEmail = file_get_contents($filePath);

        if ($rawEmail === false || trim($rawEmail) === '') {
            throw new RuntimeException('Email evidence file is empty or unreadable.');
        }

        $parser = new MailMimeParser();

        $message = $parser->parse($rawEmail, false);

        $fromHeader = $message->getHeader('From');

        $textBody = $message->getTextContent() ?? '';
        $htmlBody = $message->getHtmlContent() ?? '';

        // Extract URLs from email content
        $content = $textBody . "\n" . $htmlBody;

        preg_match_all(
            '/https?:\/\/[^\s<>"\']+/i',
            $content,
            $urlMatches
        );

        $urls = array_map(function ($url) {
            // Remove Markdown link formatting after the URL.
            $url = preg_replace(
                '/\]\(https?:\/\/[^)]+\).*$/i',
                '',
                $url
            );

            // Remove surrounding punctuation.
            return rtrim($url, ".,;:!?)]}\r\n");
        }, $urlMatches[0] ?? []);

        $urls = array_values(array_unique($urls));

        return [
            'sender_name' => $fromHeader?->getPersonName(),
            'sender_email' => $fromHeader?->getEmail(),
            'recipient' => $message->getHeaderValue('To'),
            'cc' => $message->getHeaderValue('Cc'),
            'reply_to' => $message->getHeaderValue('Reply-To'),
            'subject' => $message->getSubject(),
            'date' => $message->getHeaderValue('Date'),
            'text_body' => $textBody,
            'html_body' => $htmlBody,
            'urls' => $urls,
            'content' => $content,
        ];
    }
}

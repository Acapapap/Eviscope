<?php

namespace App\Services;

use App\Models\DetectionRule;

class RuleBasedDetectionService
{
    public function analyse(array $email): array
    {
        $rules = DetectionRule::enabled()->get();

        $matches = [];

        foreach ($rules as $rule) {
            $indicators = array_filter(
                array_map('trim', explode(',', $rule->indicator ?? ''))
            );

            $matchedIndicators = [];

            foreach ($indicators as $indicator) {
                $indicator = strtolower(trim($indicator));

                if ($indicator === '') {
                    continue;
                }

                $matched = match ($rule->indicator_type) {
                    'URL' => $this->matchesUrl($email, $indicator),
                    'Domain' => $this->matchesDomain($email, $indicator),
                    'Email content' => $this->containsText(
                        $this->getEmailContent($email),
                        $indicator
                    ),
                    'Impersonation' => $this->containsText(
                        $this->getEmailContent($email, true),
                        $indicator
                    ),
                    default => false,
                };

                if ($matched) {
                    $matchedIndicators[] = $indicator;
                }
            }

            if (!empty($matchedIndicators)) {
                $matches[] = [
                    'rule_id' => $rule->id,
                    'rule_name' => $rule->rule_name,
                    'indicator_type' => $rule->indicator_type,
                    'severity' => $rule->severity,
                    'matched_indicators' => $matchedIndicators,
                ];
            }
        }

        return $matches;
    }

    private function matchesUrl(array $email, string $indicator): bool
    {
        foreach ($email['urls'] ?? [] as $url) {
            if ($this->containsText($url, $indicator)) {
                return true;
            }
        }

        return false;
    }

    private function matchesDomain(array $email, string $indicator): bool
    {
        $domains = [];

        foreach ($email['urls'] ?? [] as $url) {
            $host = parse_url($url, PHP_URL_HOST);

            if ($host) {
                $domains[] = strtolower($host);
            }
        }

        $senderEmail = $email['sender_email'] ?? '';

        if (filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
            $domains[] = strtolower(substr(
                strrchr($senderEmail, '@'),
                1
            ));
        }

        foreach ($domains as $domain) {
            if (
                $domain === $indicator ||
                str_ends_with($domain, '.' . $indicator)
            ) {
                return true;
            }
        }

        return false;
    }

    private function getEmailContent(
        array $email,
        bool $includeSender = false
    ): string {
        $content = [
            $email['subject'] ?? '',
            $email['text_body'] ?? '',
            strip_tags($email['html_body'] ?? ''),
        ];

        if ($includeSender) {
            $content[] = $email['sender_name'] ?? '';
            $content[] = $email['sender_email'] ?? '';
        }

        return strtolower(implode(' ', $content));
    }

    private function containsText(string $content, string $indicator): bool
    {
        return str_contains(strtolower($content), strtolower($indicator));
    }
}

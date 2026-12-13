<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;

class WebSearchService
{
    /**
     * Search DuckDuckGo HTML and parse snippets.
     *
     * @param string $query
     * @return array
     */
    public function search(string $query): array
    {
        $url = 'https://html.duckduckgo.com/html/?q=' . urlencode($query);
        try {
            $html = Http::timeout(6)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
                ])
                ->get($url)
                ->body();

            if (empty($html)) {
                return [];
            }

            $dom = new \DOMDocument();
            // Suppress warnings from invalid HTML structures
            @$dom->loadHTML($html);
            $xpath = new \DOMXPath($dom);

            // DuckDuckGo HTML results list is class "result__body"
            $nodes = $xpath->query('//div[contains(@class, "result__body")]');
            $results = [];

            foreach ($nodes as $i => $node) {
                if ($i >= 5) {
                    break; // top 5 results are sufficient
                }

                $titleNode = $xpath->query('.//a[@class="result__url"]', $node)->item(0);
                $snippetNode = $xpath->query('.//a[@class="result__snippet"]', $node)->item(0);

                $title = $titleNode ? trim($titleNode->textContent) : '';
                $url = $titleNode ? trim($titleNode->getAttribute('href')) : '';

                // Clean the DuckDuckGo redirect URL format
                if (preg_match('/uddg=([^&]+)/', $url, $matches)) {
                    $url = urldecode($matches[1]);
                }

                $snippet = $snippetNode ? trim($snippetNode->textContent) : '';

                if ($title && $snippet) {
                    $results[] = [
                        'title' => $title,
                        'url' => $url,
                        'snippet' => $snippet,
                    ];
                }
            }

            return $results;
        } catch (\Throwable $exception) {
            return [];
        }
    }
}

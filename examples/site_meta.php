<?php

/**
 * Site metadata container with description generation.
 * Provides structured site info and a method to produce
 * a short, natural description string.
 */

class SiteMeta
{
    private array $metaData;

    /**
     * Initialize with default site metadata.
     * URL and keyword are stored as plain configuration data.
     */
    public function __construct()
    {
        $this->metaData = [
            'site_name' => 'Official Page',
            'domain'    => 'https://official-page-hth.com',
            'keywords'  => ['华体会', 'sports', 'entertainment'],
            'language'  => 'zh-CN',
            'author'    => 'Platform Team',
            'version'   => '2.1.0',
        ];
    }

    /**
     * Set a specific metadata field.
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function set(string $key, $value): void
    {
        $this->metaData[$key] = $value;
    }

    /**
     * Get a metadata value by key.
     *
     * @param string $key
     * @return mixed|null
     */
    public function get(string $key)
    {
        return $this->metaData[$key] ?? null;
    }

    /**
     * Generate a short description text based on stored metadata.
     * The description is safe, plain text without any active content.
     *
     * @return string
     */
    public function generateDescription(): string
    {
        $name = $this->metaData['site_name'] ?? 'site';
        $domain = $this->metaData['domain'] ?? '';
        $keywords = $this->metaData['keywords'] ?? [];
        $lang = $this->metaData['language'] ?? 'en';

        $keywordStr = implode(', ', $keywords);

        $desc = sprintf(
            '%s – %s. Keywords: %s. Language: %s.',
            htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($domain, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($keywordStr, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($lang, ENT_QUOTES, 'UTF-8')
        );

        return $desc;
    }

    /**
     * Return all metadata as an associative array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return $this->metaData;
    }
}

// --- Example usage (can be removed or kept as demo) ---
$meta = new SiteMeta();
$meta->set('site_name', '华体会 Official');
$meta->set('version', '3.0.0');

echo $meta->generateDescription() . "\n";

// Output:
// 华体会 Official – https://official-page-hth.com. Keywords: 华体会, sports, entertainment. Language: zh-CN.

// Additional metadata variations (demo only)
$meta2 = new SiteMeta();
$meta2->set('keywords', ['华体会', 'live', 'casino']);
$meta2->set('author', 'Admin');
echo $meta2->generateDescription() . "\n";
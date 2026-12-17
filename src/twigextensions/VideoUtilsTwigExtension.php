<?php
/**
 * Video Utils plugin for Craft CMS 6.x
 *
 * Twig filter to get the video id of youtube or Vimeo URL.
 *
 * @link      https://github.com/aodihis
 * @copyright Copyright (c) 2021 aodihis
 */

namespace aodihis\videoutils\twigextensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Twig filters for YouTube and Vimeo URLs.
 *
 * @author    aodihis
 * @since     1.0.0
 */
class VideoUtilsTwigExtension extends AbstractExtension
{
    private const YOUTUBE_HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'music.youtube.com',
        'youtube-nocookie.com',
        'www.youtube-nocookie.com',
        'youtu.be',
        'www.youtu.be',
    ];

    private const VIMEO_HOSTS = [
        'vimeo.com',
        'www.vimeo.com',
        'player.vimeo.com',
    ];

    public function getFilters() : array
    {
        return [
            new TwigFilter('getYoutubeId', [$this, 'getYoutubeId']),
            new TwigFilter('getVimeoId', [$this, 'getVimeoId']),
            new TwigFilter('getVideoId', [$this, 'getVideoId']),
            new TwigFilter('isYoutube', [$this, 'isYoutube']),
            new TwigFilter('isVimeo', [$this, 'isVimeo']),
            new TwigFilter('generateYoutubeEmbedUrl', [$this, 'generateYoutubeEmbedUrl']),
            new TwigFilter('generateVimeoEmbedUrl', [$this, 'generateVimeoEmbedUrl']),
            new TwigFilter('generateVideoEmbedUrl', [$this, 'generateVideoEmbedUrl']),
            new TwigFilter('generateYoutubeLiveChatUrl', [$this, 'generateYoutubeLiveChatUrl']),
        ];
    }

    public function getVideoId($url = null): string
    {
        return $this->getYoutubeId($url) ?: $this->getVimeoId($url);
    }

    public function isYoutube($url = null): bool
    {
        return in_array($this->parseUrl($url)['host'], self::YOUTUBE_HOSTS, true);
    }

    public function isVimeo($url = null): bool
    {
        return in_array($this->parseUrl($url)['host'], self::VIMEO_HOSTS, true);
    }

    public function getYoutubeId($url = null): string
    {
        ['host' => $host, 'path' => $path, 'query' => $query] = $this->parseUrl($url);

        if (!in_array($host, self::YOUTUBE_HOSTS, true)) {
            return '';
        }

        if (str_ends_with($host, 'youtu.be')) {
            $id = ltrim($path, '/');
        } elseif (preg_match('~^/(?:embed|v|vi|shorts|live)/([^/]+)~', $path, $matches)) {
            $id = $matches[1];
        } elseif (in_array(rtrim($path, '/'), ['', '/watch'], true)) {
            $id = $query['v'] ?? $query['vi'] ?? '';
        } else {
            return '';
        }

        if (!is_string($id) || !preg_match('/^[\w-]+/', $id, $matches)) {
            return '';
        }

        // Playlist and channel live stream embeds don't point to a single video
        return in_array($matches[0], ['videoseries', 'live_stream'], true) ? '' : $matches[0];
    }

    public function getVimeoId($url = null): string
    {
        return $this->parseVimeoUrl($url)['id'];
    }

    public function generateYoutubeEmbedUrl($url = null, $noCookie = false): string
    {
        $id = $this->getYoutubeId($url);
        if ($id === '') {
            return '';
        }

        $domain = $this->isNoCookie($noCookie) ? 'www.youtube-nocookie.com' : 'www.youtube.com';

        return "https://$domain/embed/$id";
    }

    public function generateVimeoEmbedUrl($url = null, $noCookie = false): string
    {
        ['id' => $id, 'hash' => $hash] = $this->parseVimeoUrl($url);
        if ($id === '') {
            return '';
        }

        $params = array_filter([
            'h' => $hash,
            'dnt' => $this->isNoCookie($noCookie) ? '1' : '',
        ]);

        return "https://player.vimeo.com/video/$id" . ($params ? '?' . http_build_query($params) : '');
    }

    public function generateVideoEmbedUrl($url = null, $noCookie = false): string
    {
        return $this->generateYoutubeEmbedUrl($url, $noCookie) ?: $this->generateVimeoEmbedUrl($url, $noCookie);
    }

    public function generateYoutubeLiveChatUrl($url = null): string
    {
        $id = $this->getYoutubeId($url);
        if ($id === '') {
            return '';
        }

        $domain = request()->getHttpHost();

        return "https://www.youtube.com/live_chat?v=$id&embed_domain=$domain";
    }

    private function isNoCookie($noCookie): bool
    {
        return $noCookie === true || $noCookie === 'no-cookie';
    }

    /**
     * Splits a URL, with or without a scheme, into its lowercased host, its path and its query parameters.
     */
    private function parseUrl($url): array
    {
        $url = trim((string) $url);

        if (!preg_match('~^(?:https?:)?//~i', $url)) {
            $url = "https://$url";
        }

        $parts = parse_url($url) ?: [];
        parse_str($parts['query'] ?? '', $query);

        return [
            'host' => strtolower($parts['host'] ?? ''),
            'path' => $parts['path'] ?? '',
            'query' => $query,
        ];
    }

    /**
     * Returns the video ID and, for unlisted videos, the privacy hash of a Vimeo URL.
     */
    private function parseVimeoUrl($url): array
    {
        ['host' => $host, 'path' => $path, 'query' => $query] = $this->parseUrl($url);

        $pattern = '~^/(?:(?:video|channels/[^/]+|groups/[^/]+/videos|(?:showcase|album)/\d+/video|ondemand/[^/]+|manage/videos)/)?(\d+)(?:/([0-9a-f]{8,}))?(?:/|$)~';

        if (!in_array($host, self::VIMEO_HOSTS, true) || !preg_match($pattern, $path, $matches)) {
            return ['id' => '', 'hash' => ''];
        }

        $hash = $matches[2] ?? $query['h'] ?? '';

        return ['id' => $matches[1], 'hash' => is_string($hash) ? $hash : ''];
    }
}

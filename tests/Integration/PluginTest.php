<?php

use aodihis\videoutils\VideoUtils;
use CraftCms\Cms\Plugin\Plugins;
use CraftCms\Cms\View\TemplateMode;

use function CraftCms\Cms\renderString;

function render(string $template, string $mode = 'site'): string
{
    return renderString($template, templateMode: TemplateMode::from($mode), escapeHtml: true);
}

it('is installed and enabled', function () {
    expect(app(Plugins::class)->getPlugin('video-utils'))->toBeInstanceOf(VideoUtils::class);
});

it('registers every filter for site and control panel templates', function (string $mode) {
    $template = <<<'TWIG'
        {%- set yt = 'https://youtu.be/dQw4w9WgXcQ' -%}
        {%- set vm = 'https://vimeo.com/76979871' -%}
        {{ yt|isYoutube ? 'y' : 'n' }} {{ vm|isVimeo ? 'y' : 'n' }}
        {{ yt|getYoutubeId }} {{ vm|getVimeoId }} {{ vm|getVideoId }}
        {{ yt|generateYoutubeEmbedUrl('no-cookie') }}
        {{ vm|generateVimeoEmbedUrl }}
        {{ yt|generateVideoEmbedUrl }}
        TWIG;

    expect(preg_split('/\s+/', trim(render($template, $mode))))->toBe([
        'y', 'y',
        'dQw4w9WgXcQ', '76979871', '76979871',
        'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ',
        'https://player.vimeo.com/video/76979871',
        'https://www.youtube.com/embed/dQw4w9WgXcQ',
    ]);
})->with(['site', 'cp']);

it('escapes the query separator of an unlisted Vimeo embed URL', function () {
    expect(render("{{ 'https://vimeo.com/76979871/8272103f6e'|generateVimeoEmbedUrl('no-cookie') }}"))
        ->toBe('https://player.vimeo.com/video/76979871?h=8272103f6e&amp;dnt=1');
});

it('renders nothing for an empty field value', function () {
    expect(render('{{ null|getVideoId }}{{ null|generateVideoEmbedUrl }}{{ null|generateYoutubeLiveChatUrl }}'))->toBe('');
});

it('uses the current host in the live chat URL', function () {
    app()->instance('request', Illuminate\Http\Request::create('https://example.test:8443/page'));

    expect(render("{{ 'https://youtu.be/dQw4w9WgXcQ'|generateYoutubeLiveChatUrl }}"))
        ->toBe('https://www.youtube.com/live_chat?v=dQw4w9WgXcQ&amp;embed_domain=example.test:8443');
});

<?php

use aodihis\videoutils\twigextensions\VideoUtilsTwigExtension;

beforeEach(function () {
    $this->extension = new VideoUtilsTwigExtension();
});

it('reads the ID of a YouTube URL', function (string $url) {
    expect($this->extension->getYoutubeId($url))->toBe('dQw4w9WgXcQ')
        ->and($this->extension->getVideoId($url))->toBe('dQw4w9WgXcQ')
        ->and($this->extension->isYoutube($url))->toBeTrue()
        ->and($this->extension->isVimeo($url))->toBeFalse();
})->with([
    'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
    'http://youtube.com/watch?feature=shared&v=dQw4w9WgXcQ',
    'https://www.youtube.com/watch?vi=dQw4w9WgXcQ',
    'https://www.youtube.com/?v=dQw4w9WgXcQ',
    'https://m.youtube.com/watch?v=dQw4w9WgXcQ',
    'https://music.youtube.com/watch?v=dQw4w9WgXcQ',
    'https://youtu.be/dQw4w9WgXcQ',
    'https://youtu.be/dQw4w9WgXcQ?si=abc',
    'https://youtu.be/dQw4w9WgXcQ/',
    'https://youtu.be/dQw4w9WgXcQ#t=10',
    'https://www.youtube.com/embed/dQw4w9WgXcQ',
    'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ',
    'https://www.youtube.com/v/dQw4w9WgXcQ',
    'https://www.youtube.com/vi/dQw4w9WgXcQ',
    'https://www.youtube.com/shorts/dQw4w9WgXcQ/',
    'https://www.youtube.com/live/dQw4w9WgXcQ',
    'youtube.com/watch?v=dQw4w9WgXcQ',
    '//www.youtube.com/embed/dQw4w9WgXcQ',
    'HTTPS://WWW.YOUTUBE.COM/watch?v=dQw4w9WgXcQ',
    ' https://youtu.be/dQw4w9WgXcQ ',
]);

it('reads the ID of a Vimeo URL', function (string $url) {
    expect($this->extension->getVimeoId($url))->toBe('76979871')
        ->and($this->extension->getVideoId($url))->toBe('76979871')
        ->and($this->extension->isVimeo($url))->toBeTrue()
        ->and($this->extension->isYoutube($url))->toBeFalse();
})->with([
    'https://vimeo.com/76979871',
    'vimeo.com/76979871',
    'https://www.vimeo.com/76979871/',
    'https://player.vimeo.com/video/76979871?h=8272103f6e',
    'https://vimeo.com/76979871/8272103f6e',
    'https://vimeo.com/76979871/1234567abc',
    'https://vimeo.com/channels/staffpicks/76979871',
    'https://vimeo.com/channels/my-channel/76979871',
    'https://vimeo.com/groups/name_1/videos/76979871',
    'https://vimeo.com/showcase/1234567/video/76979871',
    'https://vimeo.com/album/1234567/video/76979871',
    'https://vimeo.com/ondemand/film/76979871',
    'https://vimeo.com/manage/videos/76979871',
]);

it('reads short and long Vimeo IDs in full', function (string $id) {
    expect($this->extension->getVimeoId("https://vimeo.com/$id"))->toBe($id);
})->with(['12345', '123456789012']);

it('returns nothing when there is no video ID', function (?string $url) {
    expect($this->extension->getVideoId($url))->toBe('')
        ->and($this->extension->generateVideoEmbedUrl($url))->toBe('')
        ->and($this->extension->generateYoutubeLiveChatUrl($url))->toBe('');
})->with([
    null,
    '',
    'not a url',
    'http:///',
    'https://example.com/?u=youtube.com/watch?v=dQw4w9WgXcQ',
    'https://notyoutube.com/watch?v=dQw4w9WgXcQ',
    'https://youtube.com.example.com/watch?v=dQw4w9WgXcQ',
    'https://notvimeo.com/76979871',
    'https://youtu.be/',
    'https://www.youtube.com/watch',
    'https://www.youtube.com/watch?v[]=dQw4w9WgXcQ',
    'https://www.youtube.com/user/SomeChannel',
    'https://www.youtube.com/embed/videoseries?list=PL123',
    'https://www.youtube.com/embed/live_stream?channel=UC123',
    'https://vimeo.com/showcase/1234567',
    'https://vimeo.com/channels/staffpicks',
]);

it('builds YouTube embed URLs', function () {
    $url = 'https://youtu.be/dQw4w9WgXcQ';

    expect($this->extension->generateVideoEmbedUrl($url))->toBe('https://www.youtube.com/embed/dQw4w9WgXcQ')
        ->and($this->extension->generateYoutubeEmbedUrl($url, 'no-cookie'))->toBe('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ')
        ->and($this->extension->generateYoutubeEmbedUrl($url, true))->toBe('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ');
});

it('builds Vimeo embed URLs', function (string $url, mixed $noCookie, string $expected) {
    expect($this->extension->generateVideoEmbedUrl($url, $noCookie))->toBe($expected)
        ->and($this->extension->generateVimeoEmbedUrl($url, $noCookie))->toBe($expected);
})->with([
    ['https://vimeo.com/76979871', false, 'https://player.vimeo.com/video/76979871'],
    ['https://vimeo.com/76979871', 'no-cookie', 'https://player.vimeo.com/video/76979871?dnt=1'],
    ['https://vimeo.com/76979871', true, 'https://player.vimeo.com/video/76979871?dnt=1'],
    ['https://vimeo.com/76979871/8272103f6e', false, 'https://player.vimeo.com/video/76979871?h=8272103f6e'],
    ['https://player.vimeo.com/video/76979871?h=8272103f6e', 'no-cookie', 'https://player.vimeo.com/video/76979871?h=8272103f6e&dnt=1'],
]);

it('does not build an embed URL for the other provider', function () {
    expect($this->extension->generateYoutubeEmbedUrl('https://vimeo.com/76979871'))->toBe('')
        ->and($this->extension->generateVimeoEmbedUrl('https://youtu.be/dQw4w9WgXcQ'))->toBe('');
});

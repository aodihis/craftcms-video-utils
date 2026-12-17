# Get Video Id Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/) and this project adheres to [Semantic Versioning](http://semver.org/).

## 4.0.0 - 2026-12-18
### Changed
- Requires Craft CMS 6.0.0-beta.4 or later and PHP 8.5 or later.
- The embed and live chat URL filters now return an empty string when the URL has no video ID.
- Channel (`/user/…`), playlist and showcase URLs no longer return an ID.
- Passing `true` for the no-cookie argument now works the same for YouTube and Vimeo.

### Fixed
- Fix PHP deprecation warnings when a filter is given a `null` URL.
- Fix video IDs including a trailing slash or `#` fragment.
- Fix YouTube `live/`, `music.youtube.com`, `youtube-nocookie.com`, protocol-relative and uppercase-host URLs not being recognized.
- Fix Vimeo URLs with a hyphen or underscore in a channel or group name, or an ID under 6 digits, returning no ID.
- Fix Vimeo privacy hashes and showcase IDs being returned as video IDs.
- Fix embed URLs for unlisted Vimeo videos dropping the privacy hash.
- Fix other domains (e.g. `notyoutube.com`) being treated as YouTube or Vimeo.

## 3.0.3 - 2024-07-13
### Fixed 
- Remove scheme on generateYoutubeLiveChatUrl filter.
  
## 3.0.1 - 2024-06-19
### Added
- Add generateYoutubeLiveChatUrl filter.

## 3.0.0 - 2024-04-09
### Added
- Add compatibility with Craft 5.
  
## 2.0.2 - 2022-05-14
### Added
- Update README instructions.
- 
## 2.0.1 - 2022-05-14
### Added
- Fix No cookie for vimeo embedded video.
  
## 2.0.1 - 2022-05-14
### Added
- Adds No cookie feature for embedded video.

## 2.0.0 - 2022-05-06
### Added
- Adds Craft 4.0 compatibility
  
## 1.0.0 - 2021-11-21
### Added
- Initial release



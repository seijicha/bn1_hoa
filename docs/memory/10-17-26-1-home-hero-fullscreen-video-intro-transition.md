## Prompt 1: Home Landing Page Hero Fullscreen Video Zoom-Out Intro Transition

**Timestamp:** 2026-10-17 15:16:00 (UTC+8)

### Prompt Goals

- Implement a cinema-style entrance transition for first-time visitors entering the website.
- Hero video starts in fullscreen immersion on initial arrival.
- After ~2 seconds (or user scroll/skip interaction), the video smoothly zooms out to its hero bounds while the navigation bar slides down and hero text/metrics cascade into view.
- Persist state via `sessionStorage` so navigating between pages or refreshing within the session loads directly in the settled state.

### Key Decisions & Rationale

- **Modular Client Scripting (`resources/js/features/home-intro.js`):** Encapsulated transition mechanics inside an exported `initHomeIntroTransition()` function loaded via `resources/js/app.js`, strictly complying with the prohibition on inline scripts.
- **Session Continuity & Flash Prevention:** Executed an immediate top-level check for `sessionStorage.getItem('bn1_hero_intro_seen')` and `prefers-reduced-motion` prior to DOM ready to discard the intro stage with zero flash for returning visits.
- **Edge-to-Edge Header Expansion (Zero Top White Space):** Configured the navbar on `public.landing` as `fixed top-0 left-0 right-0 z-30` so `<main>` and the hero section start at exact coordinate `top: 0`. The video and centered typography expand completely across the header area edge-to-edge with zero white space.
- **Navbar Pre-Hide in HTML:** Applied `-translate-y-full opacity-0 pointer-events-none` directly in Blade for the landing page header, eliminating the visual glitch where the header was painted visible on load and animated away ("closed in") when JavaScript loaded.
- **MP4 FastStart / Web Optimization:** Identified that the 228MB `hero.mp4` had its 80KB `moov` atom at the very end of the file after `mdat`, which prevented browsers from decoding frames until the entire 228MB file was downloaded over the local server (resulting in a blank green background). Relocated the `moov` atom to offset 32 via `qtfaststart`, allowing instant frame playback.
- **Playing-Triggered 5-Second Immersion:** Synchronized the 5-second countdown to begin only when the video actually begins playing (`playing` event), ensuring visitors see the full duration of the video before the zoom-out initiates.
- **Unified Initial Video & Typography Presentation:** Unified the fullscreen view and hero section into a single container: the video and all hero typography ("Bagong Nayon 1 Homeowners Association", lead text, and community metrics) are centered on the 100vh initial screen together from frame one, then smoothly shrink/zoom out into their respective hero bounds while the navbar slides into position.
- **Accessible & Responsive Escape Latches:** Maintained clean edge-to-edge video presentation with zero buttons or badges during the intro; clicking anywhere, scroll/touch listeners, and `Escape`/`Space` keybindings remain active for early progression.
- **Undimmed Vibrant Video Presentation:** Removed all dark overlay layers (`bg-slate-950/20` and `bg-slate-950 opacity-75`) from the video, presenting it at 100% natural brightness and color while pairing hero typography and stats with `drop-shadow-md` for contrast.
- **Utility Purity:** Applied authentic Tailwind CSS utilities exclusively (`fixed top-0`, `sticky top-0`, `z-30`, `transition-all`, `duration-700`, `duration-1000`, `ease-out`, `drop-shadow-md`, `translate-y-*`) with zero arbitrary pixel brackets.

### Files Created / Modified / Deleted

- `(new)` - [`resources/js/features/home-intro.js`](file:///c:/Users/Gary/Documents/bn1_hoa/resources/js/features/home-intro.js) - Fullscreen hero video zoom-out intro transition module unifying video and typography in 100vh initial screen.
- `(modified)` - [`resources/js/app.js`](file:///c:/Users/Gary/Documents/bn1_hoa/resources/js/app.js) - Imported and registered `initHomeIntroTransition()` in `$(document).ready()`.
- `(modified)` - [`resources/components/layout/guest-navbar.blade.php`](file:///c:/Users/Gary/Documents/bn1_hoa/resources/components/layout/guest-navbar.blade.php) - Added `data-landing-nav` attribute and fixed positioning on landing route to expand video fully into the header.
- `(modified)` - [`resources/components/public/home/home-view.blade.php`](file:///c:/Users/Gary/Documents/bn1_hoa/resources/components/public/home/home-view.blade.php) - Streamlined hero section to serve as the unified fullscreen stage with undimmed video, centered typography, and drop-shadow contrast.
- `(new)` - [`docs/memory/10-17-26-1-home-hero-fullscreen-video-intro-transition.md`](file:///c:/Users/Gary/Documents/bn1_hoa/docs/memory/10-17-26-1-home-hero-fullscreen-video-intro-transition.md) - Session memory record.

/**
 * Help Videos Page - Video Availability Detection
 * 
 * Detects if video files exist and enables/disables video playback accordingly.
 * Uses HEAD requests to check video file existence without downloading.
 * 
 * @package MakerBud
 */

(function() {
    'use strict';

    // Configuration
    const CONFIG = {
        videoBaseUrl: '/wp-content/uploads/helpVideos/',
        cacheKey: 'makerbud_video_availability_v2', // v2 to invalidate old caches
        cacheExpiry: 60 * 1000, // 1 minute in milliseconds (shorter for faster updates)
        requestTimeout: 8000, // 8 seconds (longer for video loading)
        retryAttempts: 1
    };

    // Video filename mapping
    const VIDEO_MAP = {
        'GettingStarted': {
            en: 'GettingStarted_EN.mp4',
            es: 'GettingStarted_ES.mp4'
        },
        'DashboardOverview': {
            en: 'DashboardOverview_EN.mp4',
            es: 'DashboardOverview_ES.mp4'
        },
        'ManagingClients': {
            en: 'ManagingClients_EN.mp4',
            es: 'ManagingClients_ES.mp4'
        },
        'SettingUpMachines': {
            en: 'SettingUpMachines_EN.mp4',
            es: 'SettingUpMachines_ES.mp4'
        },
        'ManagingMaterials': {
            en: 'ManagingMaterials_EN.mp4',
            es: 'ManagingMaterials_ES.mp4'
        },
        'CreatingProjects': {
            en: 'CreatingProjects_EN.mp4',
            es: 'CreatingProjects_ES.mp4'
        },
        'ManagingTemplates': {
            en: 'ManagingTemplates_EN.mp4',
            es: 'ManagingTemplates_ES.mp4'
        },
        'ManagingProjects': {
            en: 'ManagingProjects_EN.mp4',
            es: 'ManagingProjects_ES.mp4'
        },
        'FinanceAndAccounting': {
            en: 'FinanceAndAccounting_EN.mp4',
            es: 'FinanceAndAccounting_ES.mp4'
        },
        'CalendarAndScheduling': {
            en: 'CalendarAndScheduling_EN.mp4',
            es: 'CalendarAndScheduling_ES.mp4'
        },
        'ProfileAndSettings': {
            en: 'ProfileAndSettings_EN.mp4',
            es: 'ProfileAndSettings_ES.mp4'
        }
    };

    // State
    let availabilityCache = {};
    let checkInProgress = false;
    let currentLang = 'en';
    let modal = null;
    let modalVideo = null;
    let modalOverlay = null;
    let modalClose = null;
    let qualitySelector = null;
    let currentVideoUrl = null;

    /**
     * Initialize the video availability system
     */
    function init() {
        const grid = document.getElementById('video-grid');
        if (!grid) return;

        // Get current language from data attribute or makerbudData
        currentLang = grid.dataset.currentLang || 
                      (window.makerbudData && window.makerbudData.currentLang) || 
                      document.documentElement.lang?.substring(0, 2) || 
                      'en';

        // Setup modal
        setupModal();

        // Load cached availability data
        loadCache();

        // DO NOT check video availability on page load - lazy load instead
        // checkAllVideos();

        // Setup intersection observer to check videos when grid comes into view
        setupIntersectionObserver(grid);

        // Listen for language changes
        setupLanguageChangeListener();
    }

    /**
     * Setup intersection observer for lazy loading video availability checks
     */
    function setupIntersectionObserver(grid) {
        // Check if IntersectionObserver is supported
        if (typeof IntersectionObserver === 'undefined') {
            // Fallback: check videos immediately if not supported
            checkAllVideos();
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Video grid is now visible, check availability
                    observer.unobserve(entry.target);
                    checkAllVideos();
                }
            });
        }, {
            rootMargin: '100px', // Start checking 100px before element is visible
            threshold: 0.1
        });

        observer.observe(grid);
    }

    /**
     * Setup video modal
     */
    function setupModal() {
        modal = document.getElementById('video-modal');
        if (!modal) return;

        modalVideo = document.getElementById('modal-video');
        modalOverlay = modal.querySelector('.video-modal__overlay');
        modalClose = modal.querySelector('.video-modal__close');
        qualitySelector = document.getElementById('video-quality');

        // Close button click
        if (modalClose) {
            modalClose.addEventListener('click', closeModal);
        }

        // Overlay click
        if (modalOverlay) {
            modalOverlay.addEventListener('click', closeModal);
        }

        // ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        // Quality selector change
        if (qualitySelector) {
            qualitySelector.addEventListener('change', function() {
                const quality = this.value;
                setVideoQuality(quality);
            });
        }

        // Setup play button listeners on video cards
        document.addEventListener('click', function(e) {
            const playBtn = e.target.closest('.video-card__play-link');
            if (playBtn) {
                e.preventDefault();
                const videoUrl = playBtn.dataset.videoUrl;
                if (videoUrl) {
                    openModal(videoUrl);
                }
            }
        });
    }

    /**
     * Open video modal
     */
    function openModal(videoUrl) {
        if (!modal || !modalVideo) return;

        // Store current video URL
        currentVideoUrl = videoUrl;

        // Set video source
        modalVideo.querySelector('source').src = videoUrl;
        modalVideo.load();

        // Reset quality selector to 1080p (default)
        if (qualitySelector) {
            qualitySelector.value = '1080';
        }

        // Set video to default 1080p quality
        setVideoQuality('1080');

        // Show modal
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden'; // Prevent body scroll

        // Play video
        modalVideo.play().catch(function() {
            // Auto-play blocked, user will need to click play
            console.log('[MakerBud Videos] Auto-play blocked, waiting for user interaction');
        });

        console.log('[MakerBud Videos] Modal opened for:', videoUrl);
    }

    /**
     * Close video modal
     */
    function closeModal() {
        if (!modal || !modalVideo) return;

        // Stop and reset video
        modalVideo.pause();
        modalVideo.currentTime = 0;

        // Hide modal
        modal.classList.remove('is-open');
        document.body.style.overflow = ''; // Restore body scroll

        // Clear source after transition
        setTimeout(function() {
            modalVideo.querySelector('source').src = '';
            modalVideo.load();
            currentVideoUrl = null;
        }, 300);

        console.log('[MakerBud Videos] Modal closed');
    }

    /**
     * Set video quality by scaling the video element
     * Since we only have 1080p files, we use CSS to downscale
     */
    function setVideoQuality(quality) {
        if (!modalVideo) return;

        const qualityMap = {
            '1080': { width: '100%', maxWidth: '1920px' },
            '720': { width: '100%', maxWidth: '1280px' },
            '480': { width: '100%', maxWidth: '854px' },
            '360': { width: '100%', maxWidth: '640px' },
            '240': { width: '100%', maxWidth: '426px' }
        };

        const settings = qualityMap[quality] || qualityMap['1080'];
        
        // Apply quality settings via CSS
        modalVideo.style.width = settings.width;
        modalVideo.style.maxWidth = settings.maxWidth;
        modalVideo.style.height = 'auto';
        
        // The browser will handle the downscaling from the 1080p source
        console.log('[MakerBud Videos] Quality set to:', quality, 'settings:', settings);
    }

    /**
     * Load cached availability data from localStorage
     */
    function loadCache() {
        try {
            const cached = localStorage.getItem(CONFIG.cacheKey);
            if (cached) {
                const data = JSON.parse(cached);
                // Check if cache is still valid
                if (data.timestamp && (Date.now() - data.timestamp) < CONFIG.cacheExpiry) {
                    availabilityCache = data.availability || {};
                }
            }
        } catch (e) {
            // localStorage not available or corrupted
            availabilityCache = {};
        }
    }

    /**
     * Save availability data to localStorage
     */
    function saveCache() {
        try {
            const data = {
                timestamp: Date.now(),
                availability: availabilityCache
            };
            localStorage.setItem(CONFIG.cacheKey, JSON.stringify(data));
        } catch (e) {
            // localStorage not available
        }
    }

    /**
     * Check availability of all videos
     */
    async function checkAllVideos() {
        if (checkInProgress) return;
        checkInProgress = true;

        const cards = document.querySelectorAll('.video-card[data-video-base]');
        const checks = [];

        console.log('[MakerBud Videos] Checking availability for ' + cards.length + ' videos (lang: ' + currentLang + ')');

        cards.forEach(card => {
            const videoBase = card.dataset.videoBase;
            if (videoBase && VIDEO_MAP[videoBase]) {
                const filename = VIDEO_MAP[videoBase][currentLang];
                if (filename) {
                    checks.push(checkVideoAvailability(videoBase, filename));
                }
            }
        });

        await Promise.allSettled(checks);
        saveCache();
        updateAllCards();
        checkInProgress = false;

        console.log('[MakerBud Videos] Check complete. Availability:', availabilityCache);
    }

    /**
     * Check if a specific video file exists
     */
    async function checkVideoAvailability(videoBase, filename) {
        const cacheKey = `${videoBase}_${currentLang}`;

        // Use cached result if available
        if (availabilityCache.hasOwnProperty(cacheKey)) {
            console.log('[MakerBud Videos] Using cached result for ' + videoBase + ':', availabilityCache[cacheKey]);
            return availabilityCache[cacheKey];
        }

        const videoUrl = CONFIG.videoBaseUrl + filename;
        console.log('[MakerBud Videos] Checking: ' + videoUrl);

        try {
            const isAvailable = await checkVideoFileExists(videoUrl);
            availabilityCache[cacheKey] = isAvailable;
            console.log('[MakerBud Videos] Result for ' + videoBase + ':', isAvailable);
            return isAvailable;
        } catch (error) {
            // On error, assume video is not available
            console.log('[MakerBud Videos] Error checking ' + videoBase + ':', error);
            availabilityCache[cacheKey] = false;
            return false;
        }
    }

    /**
     * Check if video file exists using HEAD request
     * This is much faster and doesn't download any video data
     */
    function checkVideoFileExists(url) {
        return new Promise((resolve) => {
            const xhr = new XMLHttpRequest();
            let resolved = false;

            // Set timeout
            const timeoutId = setTimeout(() => {
                if (!resolved) {
                    resolved = true;
                    xhr.abort();
                    resolve(false);
                }
            }, CONFIG.requestTimeout);

            xhr.open('HEAD', url, true);
            xhr.timeout = CONFIG.requestTimeout;

            xhr.onload = function() {
                if (!resolved) {
                    resolved = true;
                    clearTimeout(timeoutId);
                    // Consider 200-299 as available
                    resolve(xhr.status >= 200 && xhr.status < 300);
                }
            };

            xhr.onerror = function() {
                if (!resolved) {
                    resolved = true;
                    clearTimeout(timeoutId);
                    resolve(false);
                }
            };

            xhr.ontimeout = function() {
                if (!resolved) {
                    resolved = true;
                    clearTimeout(timeoutId);
                    resolve(false);
                }
            };

            xhr.send();
        });
    }

    /**
     * Update all video cards based on availability
     */
    function updateAllCards() {
        const cards = document.querySelectorAll('.video-card[data-video-base]');
        
        console.log('[MakerBud Videos] Updating ' + cards.length + ' cards...');
        
        cards.forEach(card => {
            const videoBase = card.dataset.videoBase;
            if (!videoBase || !VIDEO_MAP[videoBase]) {
                console.log('[MakerBud Videos] Skipping card - no videoBase or not in VIDEO_MAP:', videoBase);
                return;
            }

            const cacheKey = `${videoBase}_${currentLang}`;
            const isAvailable = availabilityCache[cacheKey] || false;
            
            console.log('[MakerBud Videos] Updating card ' + videoBase + ' (key: ' + cacheKey + ') available:', isAvailable);

            updateCardState(card, isAvailable);
        });
    }

    /**
     * Update a single card's state (available or coming soon)
     */
    function updateCardState(card, isAvailable) {
        const playLink = card.querySelector('.video-card__play-link');
        const comingSoon = card.querySelector('.video-card__coming-soon');

        if (!playLink || !comingSoon) {
            console.log('[MakerBud Videos] Card elements not found:', card.id);
            return;
        }

        if (isAvailable) {
            // Video is available - show play button
            console.log('[MakerBud Videos] Enabling video for:', card.dataset.videoBase);
            playLink.style.display = 'flex';
            comingSoon.style.display = 'none';
            card.classList.add('video-available');
            card.classList.remove('video-unavailable');
        } else {
            // Video not available - show coming soon
            playLink.style.display = 'none';
            comingSoon.style.display = 'flex';
            card.classList.add('video-unavailable');
            card.classList.remove('video-available');
        }
    }

    /**
     * Setup listener for language changes
     */
    function setupLanguageChangeListener() {
        // Listen for language switcher clicks
        document.querySelectorAll('.language-switcher a').forEach(link => {
            link.addEventListener('click', function() {
                const newLang = this.getAttribute('href').match(/lang=(en|es)/)?.[1];
                if (newLang && newLang !== currentLang) {
                    currentLang = newLang;
                    // Clear and re-check videos for new language
                    availabilityCache = {};
                    checkAllVideos();
                }
            });
        });

        // Also listen for makerbudData language changes
        if (window.makerbudData) {
            const originalLang = window.makerbudData.currentLang;
            Object.defineProperty(window.makerbudData, 'currentLang', {
                get: function() { return originalLang; },
                set: function(newLang) {
                    if (newLang !== currentLang) {
                        currentLang = newLang;
                        availabilityCache = {};
                        checkAllVideos();
                    }
                }
            });
        }
    }

    /**
     * Force refresh without cache
     */
    async function forceRefresh() {
        availabilityCache = {};
        try {
            localStorage.removeItem(CONFIG.cacheKey);
        } catch (e) {}
        await checkAllVideos();
    }

    /**
     * Expose functions for external use
     */
    window.makerbudHelpVideos = {
        refresh: checkAllVideos,
        forceRefresh: forceRefresh,
        getAvailability: function() { return { ...availabilityCache }; },
        clearCache: function() {
            availabilityCache = {};
            try {
                localStorage.removeItem(CONFIG.cacheKey);
            } catch (e) {}
        },
        debug: function() {
            console.log('[MakerBud Videos] Current State:', {
                currentLang: currentLang,
                availabilityCache: availabilityCache,
                config: CONFIG
            });
        },
        openModal: openModal,
        closeModal: closeModal
    };

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();

document.addEventListener('alpine:init', () => {
    Alpine.data('brochureApp', () => ({
        lang: 'ko',
        searchQuery: '',
        fullscreen: false,
        activeImage: '',
        currentThemeColor: '#303030', // Default
        imagesLoaded: [],
        products: [],
        showDetails: false,
        selectedProduct: null,
        searchResults: [],
        showToast: false,
        toastMessage: '',

        async init() {
            try {
                // Add cache-breaker to ensure we load the latest saved data
                const response = await fetch('data/products.json?v=' + new Date().getTime());
                const data = await response.json();
                this.products = data.products;
                this.imagesLoaded = new Array(this.products.length).fill(false);

                // Ensure Swiper initializes after x-for template is rendered
                this.$nextTick(() => {
                    this.initSwiper();
                    this.updateThemeColor(0);
                });
            } catch (error) {
                console.error("Failed to load products:", error);
            }
        },

        initSwiper() {
            this.swiper = new Swiper(".mySwiper", {
                direction: "horizontal",
                effect: "creative",
                speed: 1000,
                parallax: true,
                grabCursor: true,
                watchSlidesProgress: true,
                touchRatio: 1.2, // Increased sensitivity
                resistanceRatio: 0.85, // Smooth resistance at edges
                preventClicks: true,
                preventClicksPropagation: true,
                creativeEffect: {
                    prev: {
                        shadow: true,
                        translate: ["-120%", 0, -500],
                        rotate: [0, 0, -20],
                    },
                    next: {
                        shadow: true,
                        translate: ["120%", 0, -500],
                        rotate: [0, 0, 20],
                    },
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                mousewheel: true,
                keyboard: true,
                on: {
                    slideChange: (s) => {
                        this.updateThemeColor(s.activeIndex);
                    }
                }
            });
        },

        updateThemeColor(index) {
            if (this.products[index]) {
                // Smoothly update the reactive variable used in :style
                this.currentThemeColor = this.products[index].themeColor;
            }
        },

        async handleSearch() {
            const query = this.searchQuery.trim();
            if (query.length < 1) {
                this.searchResults = [];
                return;
            }

            try {
                const response = await axios.get('api/search.php', {
                    params: { q: query, lang: this.lang }
                });
                
                this.searchResults = response.data.results || [];

                // Auto-navigation for single exact match (if user finished typing or enough length)
                if (this.searchResults.length === 1 && 
                    (this.searchResults[0].code.toLowerCase() === query.toLowerCase() || 
                     this.searchResults[0].translations[this.lang].title.toLowerCase() === query.toLowerCase())) {
                    this.goToPage(this.searchResults[0].slide_index);
                }
            } catch (error) {
                console.error("Search failed:", error);
            }
        },

        submitSearch() {
            if (this.searchResults.length === 0 && this.searchQuery.length > 0) {
                this.triggerToast(this.t('no_results'));
            } else if (this.searchResults.length === 1) {
                this.goToPage(this.searchResults[0].slide_index);
            }
            // If multiple, the user will see the list and click an item
        },

        goToPage(index) {
            if (index !== -1 && this.swiper) {
                this.swiper.slideTo(index);
                this.searchResults = [];
                this.searchQuery = '';
            }
        },

        triggerToast(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => { this.showToast = false; }, 3000);
        },

        openDetails(product) {
            this.selectedProduct = product;
            this.showDetails = true;
        },

        openFullscreen(img) {
            this.activeImage = img;
            this.fullscreen = true;
            // Panzoom initialization is handled by $watch in HTML
        },

        initPanzoom() {
            // Wait for Alpine transitions to finish and layout to stabilize (e.g., 500ms transition)
            setTimeout(() => {
                const elem = document.getElementById('panzoom-element');
                if (elem) {
                    if (this.panzoom) {
                        this.panzoom.destroy();
                        this.panzoom = null;
                    }
                    
                    // Force clear any leftover styles
                    elem.style.transform = '';
                    
                    this.panzoom = Panzoom(elem, {
                        maxScale: 5,
                        minScale: 1,
                        contain: 'inside', 
                        startScale: 1,
                        step: 0.3,
                        cursor: 'move',
                        noStep: true
                    });

                    const parent = elem.parentElement;
                    // Properly bound wheel listener
                    const wheelHandler = (e) => {
                        e.preventDefault();
                        this.panzoom.zoomWithWheel(e);
                    };
                    parent.addEventListener('wheel', wheelHandler, { passive: false });

                    // Ultimate Centering Strategy:
                    // Panzoom calculates bounds upon init. If initialized while transition is happening,
                    // the parent container scale or opacity might confuse the calculation.
                    const forceFinalReset = () => {
                        if (!this.panzoom) return;
                        
                        // First reset to base
                        this.panzoom.reset({ animate: false });
                        
                        // Second reset after 100ms for safety
                        setTimeout(() => {
                            if (this.panzoom) {
                                this.panzoom.reset({ animate: true });
                            }
                        }, 100);
                    };

                    if (elem.complete) {
                        forceFinalReset();
                    } else {
                        elem.onload = forceFinalReset;
                    }
                }
            }, 600); // Higher delay to exceed the 500ms CSS transition
        },

        zoomIn() {
            if (this.panzoom) this.panzoom.zoomIn();
        },

        zoomOut() {
            if (this.panzoom) this.panzoom.zoomOut();
        },

        closeFullscreen() {
            if (this.panzoom) {
                this.panzoom.destroy();
                this.panzoom = null;
            }
            this.fullscreen = false;
        },

        t(key) {
            const translations = {
                ko: { 
                    search_placeholder: '상품코드 또는 이름 검색...',
                    no_results: '해당 제품 번호나 명칭을 찾을 수 없습니다.'
                },
                en: { 
                    search_placeholder: 'Search Product Code or Name...',
                    no_results: 'Product code or name not found.'
                },
                zh: { 
                    search_placeholder: '搜索产品代码或名称...',
                    no_results: '找不到该产品代码或名称。'
                }
            };
            return translations[this.lang][key];
        }
    }));
});

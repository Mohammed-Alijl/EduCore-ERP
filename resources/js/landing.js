document.addEventListener('alpine:init', () => {
    Alpine.data('navbar', () => ({
        hidden: false,
        scrolled: false,
        lastScrollY: 0,
        mobileMenuOpen: false,

        init() {
            this.handleScroll();
            window.addEventListener('scroll', () => this.handleScroll(), { passive: true });
        },

        handleScroll() {
            const currentScrollY = window.scrollY;
            this.scrolled = currentScrollY > 50;
            this.hidden = !this.mobileMenuOpen && !this.$el.contains(document.activeElement)
                && currentScrollY > this.lastScrollY && currentScrollY > 150;
            this.lastScrollY = currentScrollY;
        },

        toggleMobileMenu() {
            this.mobileMenuOpen = !this.mobileMenuOpen;
            this.hidden = false;
        },

        closeMobileMenu() {
            this.mobileMenuOpen = false;
        }
    }));

    Alpine.data('scrollReveal', (delay = 0) => ({
        shown: false,
        delay,

        reveal() {
            if (!this.shown) {
                setTimeout(() => { this.shown = true; }, this.delay);
            }
        }
    }));

    Alpine.data('scrollProgress', () => ({
        progress: 0,

        init() {
            window.addEventListener('scroll', () => this.updateProgress(), { passive: true });
        },

        updateProgress() {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            this.progress = docHeight > 0 ? (window.scrollY / docHeight) * 100 : 0;
        }
    }));

    Alpine.data('backToTop', () => ({
        visible: false,

        init() {
            window.addEventListener('scroll', () => this.checkVisibility(), { passive: true });
        },

        checkVisibility() {
            this.visible = window.scrollY > 500;
        },

        scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }));
});

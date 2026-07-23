import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

Alpine.directive('reveal', (el) => {
    if (prefersReducedMotion) {
        el.classList.remove('opacity-0', 'translate-y-6');
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.remove('opacity-0', 'translate-y-6');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    observer.observe(el);
});

const WILAYAH_API = 'https://www.emsifa.com/api-wilayah-indonesia/api';

Alpine.data('regionPicker', () => ({
    provinces: [],
    regencies: [],
    districts: [],
    villages: [],

    provinceId: '', provinceName: '',
    regencyId: '', regencyName: '',
    districtId: '', districtName: '',
    villageId: '', villageName: '',

    loadingRegency: false,
    loadingDistrict: false,
    loadingVillage: false,

    openProvince: false, openRegency: false, openDistrict: false, openVillage: false,
    searchProvince: '', searchRegency: '', searchDistrict: '', searchVillage: '',

    init() {
        this.provinceName = this.provinceName || '';
        fetch(`${WILAYAH_API}/provinces.json`)
            .then((res) => res.json())
            .then((data) => { this.provinces = data; });
    },

    get filteredProvinces() {
        return this.provinces.filter((p) => p.name.toLowerCase().includes(this.searchProvince.toLowerCase()));
    },
    get filteredRegencies() {
        return this.regencies.filter((r) => r.name.toLowerCase().includes(this.searchRegency.toLowerCase()));
    },
    get filteredDistricts() {
        return this.districts.filter((d) => d.name.toLowerCase().includes(this.searchDistrict.toLowerCase()));
    },
    get filteredVillages() {
        return this.villages.filter((v) => v.name.toLowerCase().includes(this.searchVillage.toLowerCase()));
    },

    triggerFieldChange() {
        this.$nextTick(() => {
            this.$el.querySelectorAll('input[type="hidden"]').forEach(input => {
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    },

    selectProvince(p) {
        this.provinceId = p.id;
        this.provinceName = p.name;
        this.openProvince = false;
        this.searchProvince = '';

        this.regencyId = ''; this.regencyName = '';
        this.districtId = ''; this.districtName = '';
        this.villageId = ''; this.villageName = '';
        this.regencies = []; this.districts = []; this.villages = [];

        this.loadingRegency = true;
        fetch(`${WILAYAH_API}/regencies/${p.id}.json`)
            .then((res) => res.json())
            .then((data) => { this.regencies = data; this.loadingRegency = false; this.triggerFieldChange(); });
    },

    selectRegency(r) {
        this.regencyId = r.id;
        this.regencyName = r.name;
        this.openRegency = false;
        this.searchRegency = '';

        this.districtId = ''; this.districtName = '';
        this.villageId = ''; this.villageName = '';
        this.districts = []; this.villages = [];

        this.loadingDistrict = true;
        fetch(`${WILAYAH_API}/districts/${r.id}.json`)
            .then((res) => res.json())
            .then((data) => { this.districts = data; this.loadingDistrict = false; this.triggerFieldChange(); });
    },

    selectDistrict(d) {
        this.districtId = d.id;
        this.districtName = d.name;
        this.openDistrict = false;
        this.searchDistrict = '';

        this.villageId = ''; this.villageName = '';
        this.villages = [];

        this.loadingVillage = true;
        fetch(`${WILAYAH_API}/villages/${d.id}.json`)
            .then((res) => res.json())
            .then((data) => { this.villages = data; this.loadingVillage = false; this.triggerFieldChange(); });
    },

    selectVillage(v) {
        this.villageId = v.id;
        this.villageName = v.name;
        this.openVillage = false;
        this.searchVillage = '';
        this.triggerFieldChange();
    },

    init() {
        this.provinceName = this.provinceName || '';
        fetch(`${WILAYAH_API}/provinces.json`)
            .then((res) => res.json())
            .then((data) => { this.provinces = data; });
    }
}));

// Header scroll interaction - shrink on scroll
window.addEventListener('scroll', () => {
    const header = document.getElementById('main-header');
    if (header) {
        if (window.scrollY > 40) {
            header.classList.remove('py-6');
            header.classList.add('py-3');
        } else {
            header.classList.add('py-6');
            header.classList.remove('py-3');
        }
    }
}, { passive: true });

// Fade-in on scroll animation (deferred to not block rendering)
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    requestAnimationFrame(() => {
        const revealElements = document.querySelectorAll('section > div');
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('reveal-active');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        revealElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 1s cubic-bezier(0.22, 1, 0.36, 1)';
            revealObserver.observe(el);
        });
    });
}

Alpine.start();

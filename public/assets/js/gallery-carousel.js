(() => {
    const lightbox = document.getElementById('photo-lightbox');
    const lightboxImage = lightbox?.querySelector('img');
    const closeButton = lightbox?.querySelector('.gallery-lightbox-close');

    document.addEventListener('click', event => {
        const trigger = event.target.closest('.photo-viewer-trigger');
        if (!trigger || !lightbox || !lightboxImage) return;
        event.preventDefault();
        lightbox.classList.toggle('gallery-lightbox-home', !trigger.closest('.gallery-current'));
        lightboxImage.src = trigger.href;
        lightboxImage.alt = trigger.dataset.photoTitle || trigger.querySelector('img')?.alt || 'Hostel photo';
        lightbox.showModal();
    });
    closeButton?.addEventListener('click', () => lightbox.close());
    lightbox?.addEventListener('click', event => {
        if (event.target === lightbox) lightbox.close();
    });

    document.querySelectorAll('[data-gallery-carousel]').forEach(carousel => {
        let slides;
        try {
            slides = JSON.parse(carousel.dataset.slides || '[]');
        } catch {
            return;
        }
        if (slides.length === 0) return;

        const link = carousel.querySelector('.gallery-current');
        const image = link?.querySelector('img');
        const previous = carousel.querySelector('.gallery-arrow-prev');
        const next = carousel.querySelector('.gallery-arrow-next');
        if (!link || !image) return;

        let index = 0;
        const show = (offset) => {
            index = Math.max(0, Math.min(slides.length - 1, index + offset));
            const slide = slides[index];
            previous.hidden = index === 0;
            next.hidden = index === slides.length - 1;
            image.classList.add('is-changing');
            window.setTimeout(() => {
                image.onload = () => image.classList.remove('is-changing');
                image.src = slide.src;
                image.alt = slide.title;
                link.href = slide.src;
                link.dataset.photoTitle = slide.title;
                if (image.complete) image.classList.remove('is-changing');
            }, 140);
        };

        previous?.addEventListener('click', () => show(-1));
        next?.addEventListener('click', () => show(1));
    });
})();

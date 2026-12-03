(() => {
    const lightbox = document.getElementById('photo-lightbox');
    const lightboxImage = lightbox?.querySelector('img');
    const closeButton = lightbox?.querySelector('.gallery-lightbox-close');

    const lightboxPrevious = lightbox?.querySelector('.gallery-arrow-prev');
    const lightboxNext = lightbox?.querySelector('.gallery-arrow-next');
    let photos = [];
    let photoIndex = 0;

    // Show one photo of the opened set; arrows hide at the first and last, as in the gallery.
    function showPhoto(index) {
        photoIndex = Math.max(0, Math.min(photos.length - 1, index));
        const photo = photos[photoIndex];
        lightboxImage.src = photo.href;
        lightboxImage.alt = photo.dataset.photoTitle || photo.querySelector('img')?.alt || 'Hostel photo';
        if (lightboxPrevious) lightboxPrevious.hidden = photoIndex === 0;
        if (lightboxNext) lightboxNext.hidden = photoIndex === photos.length - 1;
    }

    // Fade each new photo in once it has loaded.
    lightboxImage?.addEventListener('load', () => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        lightboxImage.animate([{ opacity: 0, transform: 'scale(.97)' }, { opacity: 1, transform: 'scale(1)' }], { duration: 350, easing: 'ease' });
    });

    lightboxPrevious?.addEventListener('click', () => showPhoto(photoIndex - 1));
    lightboxNext?.addEventListener('click', () => showPhoto(photoIndex + 1));
    lightbox?.addEventListener('keydown', event => {
        if (event.key === 'ArrowLeft') showPhoto(photoIndex - 1);
        if (event.key === 'ArrowRight') showPhoto(photoIndex + 1);
    });

    document.addEventListener('click', event => {
        const trigger = event.target.closest('.photo-viewer-trigger');
        if (!trigger || !lightbox || !lightboxImage) return;
        event.preventDefault();
        // Home thumbnails open as a set; any other photo opens on its own.
        const thumbs = trigger.closest('.thumbs');
        photos = thumbs ? [...thumbs.querySelectorAll('.photo-viewer-trigger')] : [trigger];
        lightbox.classList.toggle('gallery-lightbox-home', Boolean(thumbs));
        showPhoto(photos.indexOf(trigger));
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

let swiperHero;

swiperHero = () => {
    new Swiper("#swiper-hero", {
        loop: true,
        pagination: {
            el: ".swiper-pagination",
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
};

document.addEventListener("DOMContentLoaded", () => {
    swiperHero();
});

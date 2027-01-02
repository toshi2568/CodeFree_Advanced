$('body').show();

// ハンバーガーメニュー開く、閉じる
$("#js-hamburger").click(function() {
  $(".hamburger").toggleClass("is-active");
  $(".l-header__nav").toggleClass("is-open");
});

// メニュー項目選択時,元に戻す（クラス強制的に外す）
$(".l-header__nav a").click(function() {
  $(".hamburger").removeClass("is-active");
  $(".l-header__nav").removeClass("is-open");
});
 
// swiperでスライドさせる
const voiceSwiper = new Swiper(".p-top-voice__swiper", {

  spaceBetween: 35,

  loop: true,

  watchOverflow: false,

  navigation: {
    nextEl: ".p-top-voice__next",
    prevEl: ".p-top-voice__prev",
  },

  breakpoints: {
    // spサイズ
    0: {
      slidesPerView: 1,
      spaceBetween: 20,
    },

    // pcサイズ
    768: {
      slidesPerView: 3,
      spaceBetween: 35,
    }
  }
});

$(".p-top-faq__question, .p-top-faq__answer").on("click", function() {
  const $item = $(this).closest(".p-top-faq__item");
  const $question = $item.find(".p-top-faq__question");
  const $answer = $item.find(".p-top-faq__answer");
  const $arrow = $item.find(".p-top-faq__question-arrow");

  $answer.slideToggle();

  $question.toggleClass("is-open");

  $arrow.toggleClass(
    "is-open",
    $(this).hasClass("is-open")
  );
});

//ページトップへ戻るボタンの表示、非表示
const pageTop = document.querySelector(".p-fixed-buttons");

window.addEventListener("scroll", () => {

  if (window.scrollY > 300) {
    pageTop.classList.add("is-show");
  } else {
    pageTop.classList.remove("is-show");
  }

});

// ページトップへ戻るボタンの位置調整
const fixedButtons = document.querySelector(".p-fixed-buttons");
const footer = document.querySelector("footer");

function adjustFixedButtons() {

  if (!fixedButtons || !footer) return;

  const footerTop = footer.getBoundingClientRect().top;
  const windowHeight = window.innerHeight;

  if (footerTop < windowHeight) {

    const footerVisibleHeight = windowHeight - footerTop;

    fixedButtons.style.bottom = `${footerVisibleHeight}px`;

  } else {

    fixedButtons.style.bottom = "0";

  }
}

window.addEventListener("scroll", adjustFixedButtons);

adjustFixedButtons();

// 料金表のスクロールバー

const scrollArea = document.querySelector('.p-plan-table__scroll');
const scrollbar = document.querySelector('.p-plan-table__bar');
const thumb = document.querySelector('.p-plan-table__bar-thumb');

const updateScrollbar = () => {
  const visibleWidth = scrollArea.clientWidth;
  const totalWidth = scrollArea.scrollWidth;

  //つまみの横幅
  const thumbWidth = (visibleWidth / totalWidth) * 100;
  thumb.style.width = `${thumbWidth}%`;

  //つまみの移動量
  const maxScroll = totalWidth - visibleWidth;
  const maxThumbMove = scrollbar.clientWidth - thumb.clientWidth;

  const move =
    maxScroll > 0
      ? (scrollArea.scrollLeft / maxScroll) * maxThumbMove
      : 0;
  
  thumb.style.transform = `translateX(${move}px)`;
};

if (scrollArea && scrollbar && thumb) {
  scrollArea.addEventListener('scroll', updateScrollbar);
  window.addEventListener('resize', updateScrollbar);
  
  updateScrollbar();
  
  
  let isDragging = false;
  let startX = 0;
  let startScrollLeft = 0;
  
  thumb.addEventListener('pointerdown', (e) => {
    isDragging = true;
  
    startX = e.clientX;
    startScrollLeft = scrollArea.scrollLeft;
  
    thumb.setPointerCapture(e.pointerId);
  });

  thumb.addEventListener('pointermove', (e) => {
    if (!isDragging) return;
  
    const moveX = e.clientX - startX;
  
    const maxScroll =
      scrollArea.scrollWidth - scrollArea.clientWidth;
  
    const maxThumbMove =
      scrollbar.clientWidth - thumb.clientWidth;
  
    const scrollAmount =
      (moveX / maxThumbMove) * maxScroll;
  
    scrollArea.scrollLeft =
      startScrollLeft + scrollAmount;
  });
  
  thumb.addEventListener('pointerup', (e) => {
    isDragging = false;
  
    thumb.releasePointerCapture(e.pointerId);
  });
}


// お問い合わせ送信完了後のページ遷移
document.addEventListener('DOMContentLoaded', function() {

  const form = document.querySelector('.p-contact-form__contents .snow-monkey-form');

  if (form) {
    form.addEventListener('smf.submit', function(event) {
      if (event.detail.status === 'complete') {
        window.location.href = '/site-07/contact-send/';
      }
    });
  } 
});
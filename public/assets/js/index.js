  try {
      const amountButtons = document.querySelectorAll('.amount-btn');
  const amountInput = document.getElementById('donationAmount');

  amountButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      amountButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      amountInput.value = btn.dataset.amount;
    });
  });

  amountInput.addEventListener('input', () => {
    amountButtons.forEach(b => b.classList.remove('active'));
  });

  } catch (error) {
    console.error("Error setting up donation amount buttons:", error);
  }
  

  

  new Swiper(".storiesSwiper", {
    loop: true,
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
      reverseDirection: false, // false = right → left
    },
    speed: 800,
    slidesPerView: 3,
    spaceBetween: 25,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      0: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: 2,
      },
      992: {
        slidesPerView: 3,
      }
    }
  });

  

// window.addEventListener("load", function () {
//   document.getElementById("pageLoader").style.display = "none";
// });

const reveals = document.querySelectorAll(".reveal");

window.addEventListener("scroll", () => {
  reveals.forEach(el => {
    const windowHeight = window.innerHeight;
    const elementTop = el.getBoundingClientRect().top;

    if (elementTop < windowHeight - 100) {
      el.classList.add("active");
    }
  });
});

var lazyLoadInstance = new LazyLoad({ elements_selector: ".lazyload" });
const faders = document.querySelectorAll('.fade-in');
const appearOptions = { threshold:0.3 };
const appearOnScroll = new IntersectionObserver(function(entries, observer){
  entries.forEach(entry=>{
    if(entry.isIntersecting){ entry.target.classList.add('visible'); observer.unobserve(entry.target); }
  });
}, appearOptions);
faders.forEach(fader=>appearOnScroll.observe(fader));
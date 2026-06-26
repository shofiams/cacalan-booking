window.onscroll = function() {headerScroll()};

function headerScroll() {
  if (document.documentElement.scrollTop > 50) {
    console.log("scrolled")
    document.querySelector("header").classList.add("header-aktif");
  } else {
    document.querySelector("header").classList.remove("header-aktif");
  }
}
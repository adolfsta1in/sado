let first = 0;
let second = 1;
let third = 2;


function showSlide() {
  const slides = document.getElementsByClassName('singers-onesinger');
  if (first === slides.length) { first = 0 }
  if (second === slides.length) { second = 0 }
  if (third === slides.length) { third = 0 }
  
  for (let i = 0; i < slides.length; i++) {
    slides[i].style.display = 'none'
  }
  slides[first].style.display = 'flex';
  slides[second].style.display = 'flex';
  slides[third].style.display = 'flex';
  
}

function nextSlide() {
  showSlide(first += 1, second += 1, third += 1);
}

setInterval(nextSlide, 3000);

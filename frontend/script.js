let index = 0;
let slides = document.getElementsByClassName("slides");

function showSlide(n) {
  for (let i = 0; i < slides.length; i++) {
    slides[i].classList.remove("active");
  }

  slides[n].classList.add("active");
}

function changeSlide(n) {
  index += n;

  if (index >= slides.length) {
    index = 0;
  }

  if (index < 0) {
    index = slides.length - 1;
  }

  showSlide(index);
}

// auto slide
setInterval(() => {
  changeSlide(1);
}, 3000);
<script>

const searchInput = document.getElementById("searchInput");

searchInput.addEventListener("keyup", function() {

let filter = searchInput.value.toLowerCase();

let cards = document.querySelectorAll(".card");

cards.forEach(function(card){

let text = card.innerText.toLowerCase();

if(text.includes(filter)){
card.style.display = "block";
}
else{
card.style.display = "none";
}

});

});

</script>
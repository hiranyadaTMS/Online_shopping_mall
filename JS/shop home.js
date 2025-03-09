/*Senudi*/
function learnMore(shopType) {
    alert('Learn more about Shop type ' + shopType);
}
let currentIndex = 0;
const scrolling = document.querySelector('.scrolling');
const scrollimage = document.querySelectorAll('.scrollimage');
const totalItems = scrollimage.length;

document.getElementById('nextBtn').addEventListener('click', showNextImage);
document.getElementById('prevBtn').addEventListener('click', showPrevImage);

function showNextImage() {
    currentIndex++;
    if (currentIndex >= totalItems) {
        currentIndex = 0; // loop back to the start
    }
    const offset = -currentIndex * 100;
    scrolling.style.transform = `translateX(${offset}%)`;
}

function showPrevImage() {
    currentIndex--;
    if (currentIndex < 0) {
        currentIndex = totalItems - 1; // loop to the end
    }
    const offset = -currentIndex * 100;
    scrolling.style.transform = `translateX(${offset}%)`;
}

setInterval(showNextImage, 5000);
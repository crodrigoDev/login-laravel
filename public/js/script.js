const wrapper = document.querySelector('.wrapper');

function activarSignIn(){
    wrapper.classList.add('activarSignIn');
    wrapper.classList.remove('activarSignUp');
}

function activarSignUp(){
    wrapper.classList.add('activarSignUp');
    wrapper.classList.remove('activarSignIn');
}

function changeColor(color) {
    const curved = document.getElementById('curved');
    const bgAnimate = document.getElementById('bg-animate');

    bgAnimate.style.background = color;
    curved.style.background = color;
    bgAnimate.classList.add('active');

    setTimeout(function(){
        bgAnimate.classList.remove('active');
    },1200);
}

const color = document.querySelectorAll('.color');

function activarLink(){
    color.forEach((item) =>
    item.classList.remove('active'))
    this.classList.add('active')
}

color.forEach((item) =>
item.addEventListener('click', activarLink));
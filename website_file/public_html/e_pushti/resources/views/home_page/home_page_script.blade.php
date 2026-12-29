<script>
// Modal Start

// Modal 0 disabled (INO poster removed)
// var modal0 = document.getElementById("myModal0");
// var btn = document.getElementById("myBtn");
// var span = document.getElementsByClassName("close")[0];
//
// span.onclick = function() {
//   modal0.style.display = "none";
// }
//
// window.onclick = function(event) {
//   if (event.target == modal0) {
//     modal0.style.display = "none";
//   }
// }

// Modal End

document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("myModal0");
    if (modal) {
        modal.style.display = "none";
        modal.remove();
    }
});


    /**
     * PRELOAD
     * 
     * loading will be end after document is loaded
     */

    // const preloader = document.querySelector("[data-preaload]");

    // window.addEventListener("load", function() {
    //     preloader.classList.add("loaded");
    //     document.body.classList.add("loaded");
    //     // document.getElementById("circle").classList.add("d-none");
    // });
    
    //.............................back to scroll button...................................//
    //Get the button
    let mybutton = document.getElementById("btn-back-to-top");

    // When the user scrolls down 20px from the top of the document, show the button
    window.onscroll = function() {
        scrollFunction();
    };

    function scrollFunction() {
        if (document.body.scrollTop > 250 || document.documentElement.scrollTop > 250) {
            mybutton.style.display = "block";
        } else {
            mybutton.style.display = "none";
        }
    }
    // When the user clicks on the button, scroll to the top of the document
    mybutton.addEventListener("click", backToTop);

    function backToTop() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    }
    
    // ..............read more button..............//
    function readMoreFunc() {
        var dots = document.getElementById("dots");
        var moreText = document.getElementById("more");
        var btnText = document.getElementById("read_more"); 

        if (dots.style.display === "none") {
            dots.style.display = "inline";
            btnText.innerHTML = "<b>আরো পড়ুন</b>";
            moreText.style.display = "none";
        } else {
            dots.style.display = "none";
            btnText.innerHTML = "<br><b>লেখাটি ছোট করে পড়ুন</b>";
            moreText.style.display = "inline";
        }
    }


    //.............. slider modal starts.................//
    function openModal() {
        document.getElementById("myModal").style.display = "block";
    }

    function closeModal() {
        document.getElementById("myModal").style.display = "none";
    }

    var slideIndex = 1;
    showSlides(slideIndex);

    function plusSlides(n) {
        showSlides(slideIndex += n);
    }

    function currentSlide(n) {
        showSlides(slideIndex = n);
    }

    //use right, left arrow to move next and prev, and esc to close the modal
    $(document).keyup((evt) => {
        if (evt.key === 'ArrowLeft')
            return plusSlides(-1);
        if (evt.key === 'ArrowRight')
            return plusSlides(1);
        if (evt.key === 'Escape')
            return closeModal();
    });

    function showSlides(n) {
        var i;
        var slides = document.getElementsByClassName("mySlides");

        if (n > slides.length) {
            slideIndex = 1;
        }

        if (n < 1) {
            slideIndex = slides.length;
        }
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }

        slides[slideIndex - 1].style.display = "block";
    }
    //.............. slider modal end.................// 




    // media query

    function mediaQuery(x) {

        let headerNodeLink = document.querySelectorAll('.navbar_top .navbar-nav .nav-item a');

        if (x.matches) {
            console.log(headerNodeLink);
            for (let elem of headerNodeLink) {
                $(elem).css("font-size", "16px");
            }
        } else {
            for (let elem of headerNodeLink) {
                $(elem).css("font-size", "20px");
            }
        }

        try {
            let headerNodeBtn = document.getElementById('header-btn').children;
            if (x.matches) {
                for (let elem of headerNodeBtn) {
                    elem.classList.remove('btn-lg');
                    elem.classList.add('mb-1');
                }
            } else {
                for (let elem of headerNodeBtn) {
                    elem.classList.add('btn-lg');
                    elem.classList.remove('mb-1');
                }
            }
        } catch (error) {
            console.log(error.name);
        }
    }

    var x = window.matchMedia('screen and (min-width: 992px) and (max-width: 1200px)')
    mediaQuery(x) // Call listener function at run time
    x.addListener(mediaQuery) // Attach listener function on state changes
</script>

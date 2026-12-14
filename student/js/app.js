

//HOME PAGE FUNCTIONALITY NOTE:
//  This code is for the Home page functionality, including navbar, current year, smooth scroll, and image fallback.
//  It is executed when the DOM content is fully loaded.


// DOM Content Loaded event listener to initialize various functionalities when the DOM is fully loaded.


document.addEventListener("DOMContentLoaded", () => {

    initializeNavbar();
    initializeCurrentYear();
    initializeSmoothScroll();
    initializeImageFallback();

});


// Navigation bar functionality,
//  including closing the mobile navbar after clicking a link and updating the active navigation link based on the current page.


function initializeNavbar() {

    const navbar = document.querySelector(".navbar");
    const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

    if (!navbar) return;

    // Close mobile navbar after clicking a link
    navLinks.forEach(link => {

        link.addEventListener("click", () => {

            const navbarCollapse = document.querySelector("#mainNavbar");

            if (
                navbarCollapse &&
                navbarCollapse.classList.contains("show")
            ) {

                const collapseInstance =
                    bootstrap.Collapse.getOrCreateInstance(navbarCollapse);

                collapseInstance.hide();

            }

        });

    });

    // Update active navigation link
    const currentPage = window.location.pathname.split("/").pop() || "index.php";

    navLinks.forEach(link => {

        const linkPage = link.getAttribute("href");

        if (linkPage === currentPage) {

            link.classList.add("active");

        } else {

            link.classList.remove("active");

        }

    });

}


// Dynamically updates the copyright year in the footer to the current year, ensuring that the website always displays the correct year without manual updates.


function initializeCurrentYear() {

    const yearElements = document.querySelectorAll(".current-year");

    const currentYear = new Date().getFullYear();

    yearElements.forEach(element => {

        element.textContent = currentYear;

    });

}


//Smooth scrolling functionality for internal anchor links, enhancing user experience


function initializeSmoothScroll() {

    const internalLinks = document.querySelectorAll('a[href^="#"]');

    internalLinks.forEach(link => {

        link.addEventListener("click", event => {

            const targetId = link.getAttribute("href");

            if (!targetId || targetId === "#") return;

            const targetElement = document.querySelector(targetId);

            if (targetElement) {

                event.preventDefault();

                targetElement.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });

            }

        });

    });

}


//Image fallback functionality to handle broken images and provide a user-friendly experience

function initializeImageFallback() {

    const images = document.querySelectorAll("img");

    images.forEach(image => {

        image.addEventListener("error", () => {

            image.classList.add("image-error");

            image.alt = "Image currently unavailable";

        });

    });

}


//Reusable notification function to show messages to users

function showNotification(message, type = "success") {

    const notification = document.createElement("div");

    notification.className = `alert alert-${type} notification-message`;

    notification.setAttribute("role", "status");

    notification.textContent = message;

    document.body.appendChild(notification);

    requestAnimationFrame(() => {

        notification.classList.add("show");

    });

    window.setTimeout(() => {

        notification.classList.remove("show");

        window.setTimeout(() => {

            notification.remove();

        }, 300);

    }, 3000);

}






//COURSE PAGE FUNCTIONALITY NOTE:
//  This code is for the Courses page functionality, including search and filters.
//  It is executed when the DOM content is fully loaded.

document.addEventListener("DOMContentLoaded", function () {

    initializeCourseFilters();

});



 //Course search and filters functionality
  

function initializeCourseFilters() {

    const searchInput = document.getElementById("courseSearch");
    const categoryFilter = document.getElementById("categoryFilter");
    const levelFilter = document.getElementById("levelFilter");
    const priceFilter = document.getElementById("priceFilter");
    const durationFilter = document.getElementById("durationFilter");

    const resetButton = document.getElementById("resetFilters");
    const emptyResetButton = document.getElementById("emptyResetButton");

    const coursesContainer = document.getElementById("coursesContainer");
    const courseCount = document.getElementById("courseCount");
    const noCoursesMessage = document.getElementById("noCoursesMessage");


    // Stop if this is not the Courses page
    if (
        !searchInput ||
        !categoryFilter ||
        !levelFilter ||
        !coursesContainer
    ) {
        return;
    }


    // Get all dynamically generated course cards
    const courseCards = Array.from(
        coursesContainer.querySelectorAll(".course-item")
    );



    // FilterCourses function filters the courses based on search input and selected filters


    function filterCourses() {

        const searchValue = searchInput.value
            .trim()
            .toLowerCase();

        const selectedCategory = categoryFilter.value;
        const selectedLevel = levelFilter.value;
        const selectedPrice = priceFilter ? priceFilter.value : "all";
        const selectedDuration = durationFilter ? durationFilter.value : "all";


        // Filter the courses
        const filteredCourses = courseCards.filter(function (card) {

            const courseName = (card.dataset.name || "").toLowerCase();

            const categoryName = (card.dataset.categoryName || "").toLowerCase();

            const courseCategory = card.dataset.category;

            const courseLevel = (card.dataset.level || "").toLowerCase();

            const coursePrice = parseFloat(card.dataset.price || 0);

            const courseDuration = (card.dataset.duration || "").toLowerCase();


            // Search by course title OR category name
            const matchesSearch =
                courseName.includes(searchValue) ||
                categoryName.includes(searchValue);


            // Category filter
            const matchesCategory =
                selectedCategory === "all" ||
                courseCategory === selectedCategory;


            // Level filter
            const matchesLevel =
                selectedLevel === "all" ||
                courseLevel === selectedLevel;


            // Price filter
            let matchesPrice = true;

            if (selectedPrice === "under50") {
                matchesPrice = coursePrice < 50;
            } else if (selectedPrice === "50to100") {
                matchesPrice = coursePrice >= 50 && coursePrice <= 100;
            } else if (selectedPrice === "over100") {
                matchesPrice = coursePrice > 100;
            }


            // Duration filter
            let matchesDuration = true;

            const durationNumber = parseFloat(courseDuration);

            if (selectedDuration === "short") {
                matchesDuration =
                    !isNaN(durationNumber) && durationNumber <= 4;
            } else if (selectedDuration === "medium") {
                matchesDuration =
                    !isNaN(durationNumber) &&
                    durationNumber > 4 &&
                    durationNumber <= 8;
            } else if (selectedDuration === "long") {
                matchesDuration =
                    !isNaN(durationNumber) && durationNumber > 8;
            }


            return (
                matchesSearch &&
                matchesCategory &&
                matchesLevel &&
                matchesPrice &&
                matchesDuration
            );

        });


        // Show or hide course cards
        courseCards.forEach(function (card) {

            card.hidden = !filteredCourses.includes(card);

        });


        // Update number of results
        if (courseCount) {
            courseCount.textContent = filteredCourses.length;
        }


        // Show empty search message
        if (noCoursesMessage) {

            noCoursesMessage.classList.toggle(
                "d-none",
                filteredCourses.length !== 0
            );

        }

    }


    
    // Resets all filters and search input to default values and triggers filtering
    

    function resetFilters() {

        searchInput.value = "";
        categoryFilter.value = "all";
        levelFilter.value = "all";

        if (priceFilter) {
            priceFilter.value = "all";
        }

        if (durationFilter) {
            durationFilter.value = "all";
        }

        filterCourses();

    }


    //Event listeners for search input, filters, and reset buttons
    

    searchInput.addEventListener("input", filterCourses);

    categoryFilter.addEventListener("change", filterCourses);

    levelFilter.addEventListener("change", filterCourses);

    if (priceFilter) {
        priceFilter.addEventListener("change", filterCourses);
    }

    if (durationFilter) {
        durationFilter.addEventListener("change", filterCourses);
    }

    if (resetButton) {
        resetButton.addEventListener("click", resetFilters);
    }

    if (emptyResetButton) {
        emptyResetButton.addEventListener("click", resetFilters);
    }


    // Initial filtering
    filterCourses();

}

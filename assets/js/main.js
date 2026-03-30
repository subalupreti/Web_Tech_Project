// ===========================
// NAVBAR HAMBURGER MENU
// ===========================
function toggleMenu(){
    const menu = document.getElementById('dropdownMenu');
    if(menu.style.display === 'block'){
        menu.style.display = 'none';
    } else {
        menu.style.display = 'block';
    }
}

// Close menu when clicked outside
document.addEventListener('click', function(e){
    const menu = document.getElementById('dropdownMenu');
    const hamburger = document.querySelector('.hamburger');
    if(menu && hamburger){
        if(!menu.contains(e.target) && !hamburger.contains(e.target)){
            menu.style.display = 'none';
        }
    }
});

// ===========================
// LIVE SEARCH WITH AJAX
// ===========================
function liveSearch(){
    const query = document.getElementById('searchBar').value;

    if(query.length < 2){
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'search.php?location=' + query, true);
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
            // Redirect to search page with query
            window.location.href = 'search.php?location=' + query;
        }
    };
    xhr.send();
}

// Search on Enter key press
document.addEventListener('DOMContentLoaded', function(){
    const searchBar = document.getElementById('searchBar');
    if(searchBar){
        searchBar.addEventListener('keypress', function(e){
            if(e.key === 'Enter'){
                window.location.href = 'search.php?location=' + this.value;
            }
        });
    }

    const nearbySearch = document.getElementById('nearbySearch');
    if(nearbySearch){
        nearbySearch.addEventListener('keypress', function(e){
            if(e.key === 'Enter'){
                window.location.href = 'search.php?location=' + this.value;
            }
        });
    }
});

// ===========================
// SEARCH PROPERTIES FUNCTION
// ===========================
function searchProperties(){
    const query = document.getElementById('nearbySearch').value;
    if(query.trim() !== ''){
        window.location.href = 'search.php?location=' + query;
    }
}

// ===========================
// PHOTO SLIDER
// ===========================
let currentSlide = 0;

function changeSlide(direction){
    const slides = document.querySelectorAll('.slide');
    if(slides.length === 0) return;

    slides[currentSlide].classList.remove('active');
    currentSlide = (currentSlide + direction + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
}

// Auto slide every 5 seconds
setInterval(function(){
    const slides = document.querySelectorAll('.slide');
    if(slides.length > 1){
        changeSlide(1);
    }
}, 5000);

// ===========================
// BOOKING MODAL
// ===========================
function showBooking(){
    const modal = document.getElementById('bookingModal');
    if(modal){
        modal.style.display = 'flex';
    }
}

function closeBooking(){
    const modal = document.getElementById('bookingModal');
    if(modal){
        modal.style.display = 'none';
    }
}

// Close modal when clicking outside
window.addEventListener('click', function(e){
    const modal = document.getElementById('bookingModal');
    if(modal && e.target === modal){
        modal.style.display = 'none';
    }
});

// ===========================
// AJAX INQUIRY SUBMISSION
// ===========================
function submitInquiry(e){
    e.preventDefault();

    const form = document.getElementById('inquiryForm');
    const message = document.getElementById('inquiryMessage').value;
    const property_id = document.getElementById('property_id').value;

    if(message.trim() === ''){
        alert('Please write a message!');
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'submit_inquiry.php', true);
    xhr.setRequestHeader('Content-Type', 
        'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
            const response = JSON.parse(xhr.responseText);
            if(response.success){
                document.getElementById('inquirySuccess').style.display = 'block';
                document.getElementById('inquirySuccess').innerHTML = 
                    '✅ Inquiry sent successfully!';
                form.reset();
            } else {
                alert(response.message);
            }
        }
    };

    xhr.send('message=' + encodeURIComponent(message) + 
             '&property_id=' + property_id);
}
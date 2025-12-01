$(function(){

  let selectedRating = 0;
  let currentTeacherId = null;

  function renderStars(container, rating) {
    container.empty();
    for (let i = 1; i <= 5; i++) {
      const starIcon = $('<i class="far fa-star star"></i>').attr('data-rating', i);
      if (i <= rating) {
        starIcon.removeClass('far').addClass('fas selected');
      }
      container.append(starIcon);
    }
  }

  function updateAvg(teacherId) {
    $.get('fetch_reviews.php', { teacher_id: teacherId }, function(resp) {
      if (resp.status === 'success') {
        const avgRating = parseFloat(resp.avg);
        const starHtml = Array(5).fill().map((_, i) => {
          return `<i class="${i < avgRating ? 'fas' : 'far'} fa-star avg-stars"></i>`;
        }).join('');
        
        $('#avg-' + teacherId).html(
          `${starHtml} ${resp.count ? avgRating.toFixed(1) + ' (' + resp.count + ')' : 'No ratings'}`
        );
      } else {
        $('#avg-' + teacherId).text('N/A');
      }
    }, 'json');
  }

  $('.teacher-card').each(function() {
    const id = $(this).data('id');
    updateAvg(id);
  });

  $(document).on('click', '.rate-btn', function() {
    currentTeacherId = $(this).data('id');
    const teacherName = $(this).closest('.teacher-card').find('h3').text();
    $('#rateModal').addClass('active');
    $('#rateModal').find('h2').text('Rate ' + teacherName);
    $('#reviewText').val('');
    $('#reviewName').val('');
    selectedRating = 0;
    renderStars($('#starContainer'), selectedRating);
  });

  function closeModal() {
    $('#rateModal').removeClass('active');
  }
  window.closeModal = closeModal;

  $(document).on('mouseenter', '#starContainer .star', function() {
    const rating = parseInt($(this).attr('data-rating'));
    $('#starContainer .star').each(function() {
      const currentStarRating = parseInt($(this).attr('data-rating'));
      if (currentStarRating <= rating) {
        $(this).removeClass('far').addClass('fas selected');
      } else {
        $(this).removeClass('fas selected').addClass('far');
      }
    });
  }).on('mouseleave', '#starContainer .star', function() {
    renderStars($('#starContainer'), selectedRating);
  });

  $(document).on('click', '#starContainer .star', function() {
    selectedRating = parseInt($(this).attr('data-rating'));
    renderStars($('#starContainer'), selectedRating);
  });

  function submitReview() {
    if (selectedRating === 0) {
      Swal.fire({
        icon: 'warning',
        title: 'Oops...',
        text: 'Please select a star rating!',
      });
      return;
    }

    const reviewText = $('#reviewText').val();
    const reviewName = $('#reviewName').val();

    $.post('submit_review.php', {
      teacher_id: currentTeacherId,
      rating: selectedRating,
      review: reviewText,
      username: reviewName
    }, function(resp) {
      if (resp.status === 'success') {
        Swal.fire({
          icon: 'success',
          title: 'Success!',
          text: 'Thank you for your feedback.',
          showConfirmButton: false,
          timer: 1500
        });
        closeModal();
        updateAvg(currentTeacherId);
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: resp.message || 'Something went wrong.',
        });
      }
    }, 'json').fail(function() {
      Swal.fire({
        icon: 'error',
        title: 'Network Error!',
        text: 'Could not connect to the server.',
      });
    });
  }
  window.submitReview = submitReview;

  $(document).on('click', '.view-btn', function() {
    const tid = $(this).data('id');
    const teacherName = $(this).closest('.teacher-card').find('h3').text();
    $('#teacherNameReviews').text(teacherName);
    $('#reviewsList').html('Loading reviews...');
    $('#reviewsPane').addClass('open');

    $.get('fetch_reviews.php', { teacher_id: tid }, function(resp) {
      if (resp.status !== 'success') {
        $('#reviewsList').html('<p class="error-message">Error loading reviews.</p>');
        return;
      }

      let html = '';
      if (resp.reviews.length === 0) {
        html += '<p>No reviews yet for ' + teacherName + '.</p>';
      } else {
        const avgRating = parseFloat(resp.avg);
        const starHtml = Array(5).fill().map((_, i) => {
          return `<i class="${i < avgRating ? 'fas' : 'far'} fa-star avg-stars"></i>`;
        }).join('');

        html += `
          <div class="review-summary">
            <h4>Average Rating: ${starHtml} ${avgRating.toFixed(1)} (${resp.count} reviews)</h4>
            <hr>
          </div>
        `;

        resp.reviews.forEach(function(r) {
          const reviewStars = Array(5).fill().map((_, i) => {
            return `<i class="${i < parseInt(r.rating) ? 'fas' : 'far'} fa-star review-rating-star"></i>`;
          }).join('');

          html += `
            <div class="review-item">
              <p class="review-rating">${reviewStars} (${parseInt(r.rating)})</p>
              <p class="review-text">"${$('<div>').text(r.review).html()}"</p>
              <p class="review-meta">- ${r.username || 'Anonymous'} on ${r.created_at}</p>
            </div>
          `;
        });
      }
      $('#reviewsList').html(html);

    }, 'json').fail(function() {
      $('#reviewsList').html('<p class="error-message">Network error loading reviews.</p>');
    });
  });

  $('#closeReviews').on('click', function() {
    $('#reviewsPane').removeClass('open');
  });

});

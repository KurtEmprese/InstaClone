function toggleLike(button, postId) {
    const heartIcon = button.querySelector('.heart-icon');
    const container = button.parentElement.parentElement;
    const likeCount = container.querySelector('.like-count');

    const isLiking = heartIcon.src.includes('heart.png');
    const method = isLiking ? 'POST' : 'DELETE';

    // Optimistic UI update
    if (isLiking) {
        heartIcon.src = '/icons/hearted.png';
        likeCount.textContent = parseInt(likeCount.textContent) + 1;
    } else {
        heartIcon.src = '/icons/heart.png';
        likeCount.textContent = parseInt(likeCount.textContent) - 1;
    }

    fetch(`/posts/${postId}/like`, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        likeCount.textContent = data.likes_count;
        heartIcon.src = data.liked ? '/icons/hearted.png' : '/icons/heart.png';
    })
    .catch(error => {
        console.error('Like failed:', error);
        if (isLiking) {
            heartIcon.src = '/icons/heart.png';
            likeCount.textContent = parseInt(likeCount.textContent) - 1;
        } else {
            heartIcon.src = '/icons/hearted.png';
            likeCount.textContent = parseInt(likeCount.textContent) + 1;
        }
    });
}

window.toggleLike = toggleLike;
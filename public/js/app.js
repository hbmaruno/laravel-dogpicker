async function fetchJSON(url) {
    const res = await fetch(url);
    if (!res.ok) throw new Error('Network error');
    return res.json();
}

// Create a breed card
function createBreedCard(breed, container) {
    const card = document.createElement('div');
    card.className = 'breed-card';
    card.innerHTML = `<h4>${breed}</h4>
                      <img src="" alt="${breed}" width="150">
                      <br>
                      <button class="btn-like" disabled>Loading...</button>`;
    container.appendChild(card);

    const img = card.querySelector('img');
    const btn = card.querySelector('button');

    // Load image asynchronously
    fetchJSON(`/api/breed/${breed}/random`)
        .then(data => {
            const imgUrl = data.message || '/images/dog-placeholder.jpg';
            img.src = imgUrl;
            btn.disabled = false;
            btn.textContent = window.AUTH_USER.liked && window.AUTH_USER.liked.includes(breed)
                ? 'Liked'
                : 'Like';

            // Attach like button handler
            btn.onclick = async () => {
                if (btn.disabled || btn.textContent === 'Liked') return;
                try {
                    const res = await fetch('/like', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': getCsrf()
                        },
                        body: JSON.stringify({ breed, image_url: imgUrl })
                    });

                    if (res.ok) {
                        const j = await res.json();
                        addLikedToList(j);
                        btn.disabled = true;
                        btn.textContent = 'Liked';
                    } else {
                        const err = await res.json();
                        alert(err.error || 'Unable to like this dog.');
                    }
                } catch (e) {
                    alert('Error liking this dog.');
                }
            };
        })
        .catch(() => {
            img.src = '/images/dog-placeholder.jpg';
            btn.disabled = true;
            btn.textContent = 'Image failed';
        });
}

function getCsrf() {
    const token = document.querySelector('meta[name=csrf-token]');
    if (token) return token.getAttribute('content');
    return document.querySelector('input[name=_token]')?.value || '';
}

function addLikedToList(d) {
    const ul = document.getElementById('liked-list');
    const li = document.createElement('li');
    li.dataset.id = d.id;
    li.innerHTML = `${d.breed} <img src="${d.image_url}" width="80"> 
                    <button class="unlike-btn" data-id="${d.id}">Remove</button>`;
    ul.appendChild(li);
}

// Handle unlike
document.addEventListener('click', async (e) => {
    if (e.target.matches('.unlike-btn')) {
        const id = e.target.dataset.id;
        try {
            const res = await fetch('/unlike', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrf()
                },
                body: JSON.stringify({ id })
            });
            if (res.ok) e.target.closest('li').remove();
            else {
                const err = await res.json();
                alert(err.error || 'Error removing dog.');
            }
        } catch (e) {
            alert('Error removing dog.');
        }
    }
});

window.addEventListener('DOMContentLoaded', async () => {
    const container = document.getElementById('breeds');
    if (!container) return;

    try {
        const data = await fetchJSON('/api/breeds');
        const list = data.message || {};
        const breeds = Object.keys(list);

        // Create cards asynchronously without waiting for all images
        breeds.slice(0, 60).forEach(breed => createBreedCard(breed, container));
    } catch (e) {
        container.innerHTML = '<p>Failed to load dog breeds.</p>';
    }
});

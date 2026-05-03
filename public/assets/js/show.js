
document.addEventListener('DOMContentLoaded', () => {

    const mainComment = document.getElementById('comment-body');
    const focusButton = document.getElementById('focus-comment');
    const likeButton  = document.getElementById('like-button');
    const shareButton = document.getElementById('share-button');

    // csrfToken is set inline in show.php as a global variable
    const csrfToken = window.CMS_CSRF_TOKEN || '';

    // Helpers 
    const sendPostAction = async (url) => {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new URLSearchParams({ _token: csrfToken }),
        });
        if (!response.ok) { const err = await response.json(); throw err; }
        return await response.json();
    };

    // Focus comment 
    if (focusButton && mainComment) {
        focusButton.addEventListener('click', () => {
            mainComment.focus();
            mainComment.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    }

    // Like 
    if (likeButton) {
        likeButton.addEventListener('click', async () => {
            if (likeButton.dataset.busy === '1') return;
            likeButton.dataset.busy = '1';
            try {
                const payload = await sendPostAction(likeButton.dataset.action);
                likeButton.dataset.liked = payload.liked ? '1' : '0';
                likeButton.classList.toggle('active', !!payload.liked);
                likeButton.querySelector('.action-text').textContent = payload.liked ? 'Liked' : 'Like';
                const countSpan = likeButton.querySelector('#like-count');
                if (countSpan) countSpan.textContent = String(payload.likes_count);
            } catch (error) {
                if (error.login_url) window.location.href = error.login_url;
            } finally {
                likeButton.dataset.busy = '0';
            }
        });
    }

    // Share 
    if (shareButton) {
        shareButton.addEventListener('click', async () => {
            if (shareButton.dataset.busy === '1') return;

            const shareUrl = shareButton.dataset.postUrl;
            let shared = false;

            if (navigator.share) {
                try { await navigator.share({ title: document.title, url: shareUrl }); shared = true; }
                catch (e) { if (e.name !== 'AbortError') shared = false; }
            }

            if (!shared && navigator.clipboard) {
                try { await navigator.clipboard.writeText(shareUrl); shared = true; } catch (e) {}
            }

            if (!shared) { window.prompt('Copy this link:', shareUrl); shared = true; }
            if (!shared) return;

            shareButton.dataset.busy = '1';
            try {
                const payload = await sendPostAction(shareButton.dataset.action);
                const countSpan = shareButton.querySelector('#share-count');
                if (countSpan) countSpan.textContent = String(payload.shares_count);

                const textSpan = shareButton.querySelector('.action-text');
                const orig = textSpan ? textSpan.textContent : '';
                if (textSpan) {
                    textSpan.textContent = 'Shared!';
                    setTimeout(() => { if (textSpan) textSpan.textContent = orig; }, 2000);
                }
            } finally {
                shareButton.dataset.busy = '0';
            }
        });
    }

    // Reply toggle 
    document.querySelectorAll('[data-reply-toggle]').forEach(button => {
        button.addEventListener('click', () => {
            const form = document.getElementById(button.dataset.replyToggle);
            if (!form) return;
            document.querySelectorAll('.reply-form').forEach(f => f.setAttribute('hidden', 'hidden'));
            if (form.hasAttribute('hidden')) {
                form.removeAttribute('hidden');
                const textarea = form.querySelector('textarea');
                if (textarea) textarea.focus();
            }
        });
    });

    // Reply cancel
    document.querySelectorAll('[data-reply-cancel]').forEach(button => {
        button.addEventListener('click', () => {
            const form = document.getElementById(button.dataset.replyCancel);
            if (form) form.setAttribute('hidden', 'hidden');
        });
    });
});
// Clamp long shop descriptions behind "Read more". Without JS the full text just shows.
document.querySelectorAll('.desc').forEach((desc) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'more';
    button.textContent = 'Read more';
    button.setAttribute('aria-expanded', 'false');
    desc.classList.add('clamp');
    desc.after(button);
    button.addEventListener('click', () => {
        const open = !desc.classList.toggle('clamp');
        button.setAttribute('aria-expanded', open);
        button.textContent = open ? 'Read less' : 'Read more';
    });
    // Short texts keep the (invisible) button's space so the boxes line up.
    new ResizeObserver(() => {
        if (desc.classList.contains('clamp')) {
            button.style.visibility = desc.scrollHeight > desc.clientHeight ? '' : 'hidden';
            desc.classList.toggle('cut', desc.scrollHeight > desc.clientHeight);
        }
    }).observe(desc);
});

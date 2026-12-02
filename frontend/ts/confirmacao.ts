document.addEventListener('submit', evento => {
    if (!(evento.target instanceof HTMLFormElement)) return;
    const mensagem = evento.target.querySelector<HTMLElement>('[data-confirmar]')?.dataset.confirmar;
    if (mensagem && !window.confirm(mensagem)) evento.preventDefault();
});


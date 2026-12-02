const rota = '../controladores/rota.php?acao=';
let temporizador: number;
let fila: Promise<void> = Promise.resolve();
let atividadePendente = false;

async function consultar(renovar: boolean): Promise<void> {
    try {
        const resposta = await fetch(rota + (renovar ? 'atividade' : 'sessao'), {
            method: renovar ? 'POST' : 'GET',
            headers: { 'X-Aurora-Sessao': '1' },
            cache: 'no-store',
        });
        if (resposta.status === 401) {
            location.replace('autentificar.html?erro=inatividade');
            return;
        }
        if (!resposta.ok) throw new Error('Falha ao consultar a sessão');
        const dados: { segundosRestantes: number } = await resposta.json();
        clearTimeout(temporizador);
        temporizador = window.setTimeout(verificar, dados.segundosRestantes * 1000);
    } catch {
        clearTimeout(temporizador);
        temporizador = window.setTimeout(verificar, 2000);
    }
}

function verificar(): void {
    fila = fila.then(() => consultar(false));
}

function registrarAtividade(evento: Event): void {
    if (!evento.isTrusted || atividadePendente) return;
    atividadePendente = true;
    fila = fila.then(async () => {
        atividadePendente = false;
        await consultar(true);
    });
}

for (const evento of ['pointerdown', 'keydown', 'input', 'wheel']) {
    document.addEventListener(evento, registrarAtividade, { passive: true });
}
window.addEventListener('pageshow', verificar);
document.addEventListener('visibilitychange', () => {
    if (!document.hidden) verificar();
});


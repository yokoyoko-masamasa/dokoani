// ランク順変更の画面で、矢印ボタンで行を入れ替える（素のJavaScript）
const sortList = document.getElementById('want-sort-list');

if (sortList) {
    // 行の並びで順位を1から振り直し、端の矢印を隠して押せなくする
    const refresh = () => {
        const rows = [...sortList.children];

        rows.forEach((row, index) => {
            row.querySelector('[data-rank]').textContent = index + 1;
            const up = row.querySelector('[data-move="up"]');
            const down = row.querySelector('[data-move="down"]');
            up.disabled = index === 0;
            up.classList.toggle('invisible', up.disabled);
            down.disabled = index === rows.length - 1;
            down.classList.toggle('invisible', down.disabled);
        });
    };

    // 全行のボタンを1つのリスナーで受ける
    sortList.addEventListener('click', (event) => {
        const button = event.target.closest('[data-move]');

        // 矢印ボタン以外のクリックは何もしない
        if (!button) {
            return;
        }

        const row = button.closest('li');

        // 隣の行を動かして入れ替える。押した行は外さないのでフォーカスが残る
        if (button.dataset.move === 'up' && row.previousElementSibling) {
            row.after(row.previousElementSibling);
        } else if (button.dataset.move === 'down' && row.nextElementSibling) {
            row.before(row.nextElementSibling);
        }

        refresh();

        // 押したボタンが端で押せなくなったら、同じ行のもう一方へ移す
        if (button.disabled) {
            const other = button.dataset.move === 'up' ? 'down' : 'up';
            row.querySelector(`[data-move="${other}"]`).focus();
        }
    });
}

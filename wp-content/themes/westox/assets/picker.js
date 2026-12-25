(function () {
  const box = document.querySelector('.wx-pick');
  if (!box || !window.wxPalettes) return;
  const $ = s => box.querySelector(s);
  const select = $('select'), search = $('input[type=search]'), grid = $('.wx-grid');
  const all = Object.values(wxPalettes).flat();
  Object.keys(wxPalettes).forEach(n => select.add(new Option(n, n)));
  const tabs = $('.wx-tabs');
  Object.keys(wxPalettes).forEach(n => {
    const t = document.createElement('button'); t.type = 'button'; t.textContent = n;
    t.onclick = () => { select.value = n; select.onchange(); };
    tabs.append(t);
  });
  function render() {
    [...tabs.children].forEach(t => t.setAttribute('aria-pressed', t.textContent === select.value));
    const q = search.value.trim().toLowerCase();
    const list = q ? all.filter(c => (c[1] + ' ' + c[2]).toLowerCase().includes(q)) : wxPalettes[select.value] || [];
    grid.replaceChildren(...list.map(([hex, name, code]) => {
      const b = document.createElement('button'), s = document.createElement('span');
      b.type = 'button'; b.style.background = hex; b.title = name; s.textContent = code; b.append(s);
      b.setAttribute('aria-pressed', $('[name=wx_color]').value === code + '|' + name);
      b.onclick = () => {
        $('.wx-chip').style.background = hex;
        $('.wx-label').textContent = name + ' (' + code + ')';
        $('[name=wx_color]').value = code + '|' + name;
        const p = document.querySelector('.wx-preview');
        if (p) { p.querySelector('.wx-chip').style.background = hex; p.querySelector('strong').textContent = name + ' (' + code + ')'; }
        grid.querySelectorAll('button').forEach(x => x.setAttribute('aria-pressed', x === b));
      };
      return b;
    }));
    if (!list.length) grid.textContent = 'Không tìm thấy mã màu này.';
  }
  select.onchange = () => { search.value = ''; render(); };
  search.oninput = render;
  search.onkeydown = e => { if (e.key === 'Enter') e.preventDefault(); };
  render();
})();

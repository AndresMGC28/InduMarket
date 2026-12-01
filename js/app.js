(function () {
  var b = document.body, api = b.dataset.api, n = +b.dataset.n || 0;
  var bd = document.getElementById('bd-msg'), t = document.getElementById('toast'), tn = document.getElementById('toast-n');
  if (!api || !bd || !t) return;
  var hide = function () { t.hidden = true; };
  document.getElementById('toast-x').addEventListener('click', hide);
  if (!t.hidden) setTimeout(hide, 8000);
  function poll() {
    fetch(api, { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (d) {
      bd.textContent = d.n; bd.hidden = !d.n;
      if (d.n > n) { tn.textContent = d.n; t.hidden = false; setTimeout(hide, 8000); }
      document.title = (d.n ? '(' + d.n + ') ' : '') + document.title.replace(/^\(\d+\) /, '');
      n = d.n;
    }).catch(function () {});
  }
  setInterval(poll, 15000);
})();

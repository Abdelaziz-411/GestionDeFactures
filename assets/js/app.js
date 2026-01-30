document.addEventListener('DOMContentLoaded', function () {
  var addBtn = document.getElementById('add-line');
  var container = document.getElementById('lines-container');
  var tpl = document.getElementById('line-template');
  if (!addBtn || !container || !tpl) return;
  function nextIndex() {
    return container.querySelectorAll('.line-item').length;
  }
  function addLine() {
    var idx = nextIndex();
    var html = tpl.innerHTML.replaceAll('__INDEX__', String(idx)).replaceAll('__INDEX_DISPLAY__', String(idx + 1));
    var div = document.createElement('div');
    div.innerHTML = html;
    var fs = div.firstElementChild;
    container.appendChild(fs);
  }
  addBtn.addEventListener('click', addLine);
  container.addEventListener('click', function (e) {
    var t = e.target;
    if (t && t.classList.contains('remove-line')) {
      var items = container.querySelectorAll('.line-item');
      if (items.length > 1) {
        var fs = t.closest('.line-item');
        if (fs) fs.remove();
      }
    }
  });
});

function showTypeFields(type) {
    document.querySelectorAll('.type-fields').forEach(function(el) {
        el.style.display = 'none';
    });
    if (type) document.getElementById(type + '-fields').style.display = 'block';
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[name="StudType"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            showTypeFields(this.value.toLowerCase());
        });
    });

    var form = document.querySelector('form[data-init-type]');
    if (!form) return;

    var type = form.getAttribute('data-init-type');
    if (type && type !== '-') {
        showTypeFields(type);
    } else {
        document.querySelectorAll('input[name="StudType"]').forEach(function(r) { r.checked = false; });
        document.querySelectorAll('.type-fields').forEach(function(el) { el.style.display = 'none'; });
    }
});

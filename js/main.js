document.addEventListener('DOMContentLoaded', function(){

  if (window.location.search.indexOf('thanks=1') !== -1){
    document.querySelector('form').classList.add('hidden');
    document.getElementById('thanks').classList.remove('hidden');
  }

  document.getElementById('form-eval').addEventListener('submit', function(e){

    var q = document.querySelectorAll('.questions .question');

  });
});
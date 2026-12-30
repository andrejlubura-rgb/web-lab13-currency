// The page only talks to OUR backend (api/...). The backend talks to the public API.
function convert() {
  const query = { from: $('#from').val(), to: $('#to').val(), amount: $('#amount').val() };
  $('#result').text('Loading…');
  $.ajax({ url: 'api/convert.php', data: query, dataType: 'json' })
    .done(function (r) {
      $('#result').empty().append(
        $('<p class="h4">').text(query.amount + ' ' + query.from + ' = ' + r.result + ' ' + query.to),
        $('<p class="mb-0">').text('Rate ' + r.rate + ', published ' + r.date)
      );
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#form').on('submit', function (e) { e.preventDefault(); convert(); });
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  convert();
});

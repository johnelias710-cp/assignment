$(function(){
$('#regForm').on('submit', function(e){
e.preventDefault();
var $btn = $('#submitBtn');
$btn.prop('disabled', true).text('Submitting...');


// simple client-side validation example
var email = $('#email').val().trim();
if(!email){
alert('Please enter an email');
$btn.prop('disabled', false).text('Submit');
return;
}


// send via AJAX to submit.php, expect an HTML fragment back
$.ajax({
	url: $(this).attr('action'),
	method: 'GET',
	data: $(this).serialize(),
	dataType: 'html'
})
.done(function(responseHtml){
$('#result').html(responseHtml);
// optionally clear the form
$('#regForm')[0].reset();
})
.fail(function(xhr, status){
var msg = 'Submission failed. Please try again.';
$('#result').html('<div class="card-result"><h2>Error</h2><p class="meta">'+msg+'</p></div>');
})
.always(function(){
$btn.prop('disabled', false).text('Submit');
});
});
});
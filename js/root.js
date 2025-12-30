$(document).ready(function(){
	var sliderinterval = 2500;
	$('.sidenav').sidenav();
	$('.tabs').tabs();
	$('.tooltipped').tooltip();
	$('.collapsible').collapsible();
	$('.slider').slider({
		interval:sliderinterval,
		height:300
	});
	if($(document).width()<=600)
	{
		$('.slider').slider({
			height:200,
			interval:sliderinterval,
			indicators:true
		});
	}
	if($(document).width()>=600)
	{
		$('#bottomFixedDivision').hide();
		$('#bottomFixedDivision').fadeOut();
	}
	$(document).on('click','.selected_item',function(){
		var id = $(this).data("name");
		$('.selected_item').attr('href', 'items_home.php?id='+id);
		//alert(n);
	});
	$('.carousel.carousel-slider').carousel({
	    fullWidth: true,
	    indicators:true,
	    duration:200
	});
		
});
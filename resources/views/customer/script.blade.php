<script type="text/javascript">
$(document).ready(function() {
    $("#preloader").hide();
    //getenquiries();
});

function getenquiries() {
    var getenquiriesurl = "{{url('/getenquiries')}}/{{$mobile}}";
    $.getJSON(getenquiriesurl, function(data) {
            $(".enqhtml").html(data.enqhtml);
    });
}

$('.btnsearch').click(function() {
    var searchby = $(this).data("action");
    $(".searchby").html(searchby);
    var searchid = $("#searchid").val();
    if (searchid == '') {searchid = '0'; }
    searchid = searchid.replace("/", "__"); 
    if (searchby == 'mobile') {
        var seachurl = "{{url('/customercec')}}/"+searchid+"/{{$listid}}/{{$leadid}}/0";
    }
    else if (searchby == 'chassis') {
        var seachurl = "{{url('/customerchassissearch')}}/"+searchid+"/{{$listid}}/{{$leadid}}";
    }
    else if (searchby == 'regno') {
        var seachurl = "{{url('/customerregsearch')}}/"+searchid+"/{{$listid}}/{{$leadid}}";
    }
    window.location.href = seachurl;
});
</script>






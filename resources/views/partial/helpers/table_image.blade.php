@if($image != null)
    <img src="{{ asset($image) }}" class="img-responsive table-image" alt="">
@else
    <img src="{{ asset('assets/common/images/avator.jpg') }}" class="img-responsive table-image" alt="">
@endif

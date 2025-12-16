@if(Session::has('message'))
    @php
        $alert_type = "";
        $icon = "";
        if(Session::get('status') === "success"){
            if(Session::get('type') === "store"){
                $alert_type = "success";
                $icon = "check-circle";
            } elseif(Session::get('type') === "update"){
                $alert_type = "info";
                $icon = "info-circle";
            }

        } elseif(Session::get('status') === "error"){
            if(Session::get('type') === "warning"){
                $alert_type = "warning";
                $icon = "exclamation-triangle-circle";
            } elseif(Session::get('type') === "danger"){
                $alert_type = "danger";
                $icon = "times-circle";
            }

        }

    @endphp

    <div class="alert alert-{{ $alert_type }} border-0 bg-{{ $alert_type }} alert-dismissible fade show">
        <div class="text-white">
            <i class="fa fa-{{ $icon }}"></i>
            {{ Session::get('message') }}
        </div>
        <button type="button" class="btn-close btn-dismiss" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

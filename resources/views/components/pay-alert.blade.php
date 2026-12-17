 <div class="col-lg-12">
             @if(Auth::user()->action =='Yes')
            <div class="alert alert-warning ">
                
                <i class="fa fa-info-circle"></i> YOU ARE REQUIRED UPGRADE YOUR ACCOUNT WITH ( {{$settings->currency}}{{Auth::user()->amount}}) IMMEDIATELY!!!
            </div>
            @endif
        </div>
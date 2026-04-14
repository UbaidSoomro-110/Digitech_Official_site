@include('header')


<div class="wrapper">
    <div class="colored">
        <div class="container-fluid pt-4 pb-4 contact ps-5 applyCV">

            <div class="row mt-4">
                <div class="col-sm-10">
                    <div class="col-12 text-center">
                        <h4 class="mb-4 text-center ps-5">Apply Now</h4>
                    </div>
                    @include('flashmessage')
                    <form class="ps-5" method="post" action="{{url('applycv')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-sm-12 mb-4">
                                <label>Subject</label>
                                <input type="text" name="subject"  class="form-control" value="{{ app('request')->input('value') }}" readonly style="border:none !important; background-color: white;">
                            </div>
                        </div>
                        <div class="row">

                            <div class="col-sm-6 mb-4">
                                <label>Name <span class="text-danger" style="font-size:20px">*</span></label>
                                <input type="text" name="name"  id="my-field" class="form-control" placeholder="Fullname" required>
                            </div>
                            <div class="col-sm-6 mb-4">
                                <label>Email <span class="text-danger" style="font-size:20px">*</span></label>
                                <input type="text" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="col-sm-6 mb-4">
                                <label>Phone <span class="text-danger" style="font-size:20px">*</span></label>
                                <input type="number" name="phone" class="form-control" placeholder="Phone" onkeydown="return numericOnly(event);" required>
                            </div>
                            <div class="col-sm-6 mb-4">
                                <label>Upload Your CV <span class="text-danger" style="font-size:20px">*</span></label>
                                <input type="file" name="file" class="form-control" required onchange="enableBtn()">

                            </div>
                            <div class="col-12 text-center">
                                <input type="submit" class="btn btn-transparent" style="background-color: #181F44; color: white; margin-top: 10px;" name="btn" value="Submit" id="button1" disabled="disabled">
                            </div>
                            <script>
                                function enableBtn() {
                                    document.getElementById("button1").disabled = false;
                                }
                            </script>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    @include('footer')

    <script>
        function numericOnly(event) {
            var key = event.keyCode;
            return ((key >= 48 && key <= 57) || key == 8 || key == 43);
        };
    </script>
    <script> 
function testInput(event) {
   var value = String.fromCharCode(event.which);
   var pattern = new RegExp(/[a-zåäö ]/i);
   return pattern.test(value);
}

$('#my-field').bind('keypress', testInput);
</script>
    </body>

    </html>
<!-- Page Heading -->
@extends('admin.admin_master')
@section('content')
    <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div  class="container-xxl">
                <div class="row">
                    <div >
                       
                        <div class="card m-4 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                            <div class=" w-full">
                                @include('profile.partials.update-profile-information-form')
                            </div>
                        </div>


                        <div class="card m-4 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                            <div class="w-full">
                                @include('profile.partials.update-password-form')
                            </div>
                        </div>

                        <div class=" card m-4 p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                            <div class="w-full">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                        
                    </div>
                
                </div>
            </div>
        </div>
    </div>
@endsection


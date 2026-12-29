@extends('backend.layouts.master')
@section('content')
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
            <hr>
        </nav>
    </div>
    <div class="container">
        <div class="row g-4">

            <div class="col-md-3">
                <a href="{{ route('user.index') }}">
                    <div class="dashboard-box bg-primary text-white font-weight-bold p-4">
                        <h4>User</h4>
                        <p>{{ $users->count() }}</p>
                    </div>
                </a>
            </div>


            <div class="col-md-3">
                <a href="{{ route('chapter.index') }}">
                    <div class="dashboard-box bg-info text-white font-weight-bold p-4">
                        <h4>Chapter</h4>
                        <p>{{ $chapters->count() }}</p>
                    </div>
                </a>
            </div>


            <div class="col-md-3">
                <a href="{{ route('lesson.index') }}">
                    <div class="dashboard-box bg-success text-white font-weight-bold p-4">
                        <h4>Lesson</h4>
                        <p>{{ $lessons->count() }}</p>
                    </div>
                </a>
            </div>


            <div class="col-md-3">
                <a href="{{ route('quiz.index') }}">
                    <div class="dashboard-box bg-danger text-white font-weight-bold p-4">
                        <h4>Quiz</h4>
                        <p>{{ $quizzes->count() }}</p>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('quiz.index') }}">
                    <div class="dashboard-box bg-warning text-white font-weight-bold p-4">
                        <h4>Active Auth Users</h4>
                        <p>{{ $activeUsersCount }}</p>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('quiz.index') }}">
                    <div class="dashboard-box bg-primary text-white font-weight-bold p-4">
                        <h4>Total Active Users</h4>
                        <p>{{ $activeGuestsCount }}</p>
                    </div>
                </a>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-md-6 mb-md-5 mb-3">
                <div class="chartCard bg_light_blue rounded-16 shadow-1 m-md-auto w-100 h-100">
                    <div class="chartBox w-100">
                        <canvas id="adminPieChart" style="height: 400px !important; padding-block: 10px;"></canvas>
                    </div>
                </div>
            </div>
    
            <div class="col-md-6 mb-md-5 mb-3">
                <div class="chartCard bg_light_blue rounded-16 shadow-1 m-md-auto w-100 h-100">
                    <div class="chartBox w-100">
                        <canvas id="adminGenderPieChart" style="height: 400px !important; padding-block: 10px;"></canvas>
                    </div>
                </div>
            </div>

            <h3>Division Wise Students</h3>
            <div class="col-md-12 mb-md-5 mb-3">
                <div class="chartCard bg_light_blue rounded-16 shadow-1 m-md-auto w-100 h-100">
                    <div class="chartBox w-100">
                        <canvas id="adminStudentPieChart" style="height: 400px !important; padding-block: 10px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <h4>Students</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Sl No</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Division</th>
                    <th>Completed Lesson</th>
                    <th>Completed Lesson (%)</th>
                    <th>Total Mark</th>
                    <th>Average Mark</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($students as $key => $student)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $student->name ?? "" }}</td>
                        <td>{{ $student->dob ?? "" }}</td>
                        <td>{{ $student->division ?? "" }}</td>
                        <td>
                            @php
                                $completed_course = App\Models\Result::where("user_id", $student->id)->count();
                                if(isset($completed_course)){
                                    echo $completed_course;
                                }
                                else{
                                    echo "";
                                }
                            @endphp
                        </td>

                        <td>
                            @php
                                $total_course = App\Models\Lesson::count();
                                $completed_course = App\Models\Result::where("user_id", $student->id)->count();
                                if(isset($completed_course)){
                                    echo $total_course ? (int)($completed_course/$total_course * 100) . '%' : 0 . '%';
                                }
                                else{
                                    echo "";
                                }
                            @endphp
                        </td>

                        <td>
                            @php
                                $total_marks = App\Models\Result::where("user_id", $student->id)->sum("correct_ans");
                                if(isset($total_marks)){
                                    echo $total_marks;
                                }
                                else{
                                    echo "0";
                                }
                            @endphp
                        </td>
                        <td>
                        @php
                            if(isset($completed_course) && isset($total_marks) && $total_marks>0){
                                $avg = round((int)$total_marks/$completed_course, 2);
                                if($avg < 0){
                                    echo "0";
                                }
                                else{
                                    echo $avg;
                                }
                            }
                            else{
                                echo "0";
                            }
                        @endphp

                        </td>
                    </tr>
                @endforeach

                <!-- Add more rows as needed -->
            </tbody>
        </table>
        <div class="d-flex justify-content-end">
            <a href="{{ route('student.index') }}" class="btn btn-primary btn-sm text-white"> <i class="fa-solid fa-eye"></i> View More</a>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('body').addClass('cloud-bg');
        });
    </script>
    {{-- graph bar --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>

    {{-- <script src="{{ asset("assets/js/ChartJs.js") }}"></script> --}}
    @include("frontend.layouts.partials.admin-chart")
    @include("frontend.layouts.partials.admin-gender-chart")
    @include("frontend.layouts.partials.admin-division-student-chart")

@endsection

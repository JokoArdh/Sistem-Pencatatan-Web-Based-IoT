@extends('layouts.dashboard')
@section('container')
    <h2>Data Logging</h2>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
    <div id="pagination">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
              
            </ul>
          </nav>
    </div>
    <script type="text/javascript">
        $(function(){
            callApi(1)
        })
        function callApi(page){
            $.ajax({
                url: "{{ url('api/showdata') }}?page=" + page,
                method: 'GET',
                datatype: 'json',
                success: function(tampil){
                    $("table tbody").html('')
                    tampil.data.data.forEach(function(item, index){
                        //formate tanggal
                        let date = new Date(item.created_at);
                        let options = {
                            hour: '2-digit', minute: '2-digit', second: '2-digit',
                            hour12: false
                        }
                        let formattedDate = date.toLocaleDateString('en-GB', options);
                        $("table tbody").append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.data}</td>
                            <td>${formattedDate}</td>
                        </tr>
                    `)
                    });
                    console.log(tampil);
                    renderPagination(tampil);
                },
                error:function(err){
                    alert(err)
                }
            });
        }

        function renderPagination(data) {
            $('#pagination').html('');
            if (data.data.last_page > 1) {
                if (data.data.current_page > 1) {
                    $('#pagination').append(`<button type="button" class="btn btn-outline-primary" onclick="callApi(${data.data.current_page - 1})">Previous</button>`);
                }
                for (let i = 1; i <= data.data.last_page; i++) {
                    $('#pagination').append(`<button type="button" class="btn btn-outline-primary" onclick="callApi(${i})">${i}</button>`);
                }
                if (data.data.current_page < data.data.last_page) {
                    $('#pagination').append(`<button type="button" class="btn btn-outline-primary" onclick="callApi(${data.data.current_page + 1})">Next</button>`);
                }
            }
        }
    </script>
@endsection
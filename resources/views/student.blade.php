<x-admin.layout title="Student">

    <h1 class="text-3xl font-bold mb-5">Daftar Student</h1>

    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="border: 1px solid #333; padding: 8px;">No</th>
                <th style="border: 1px solid #333; padding: 8px;">Name</th>
                <th style="border: 1px solid #333; padding: 8px;">Kelas</th>
                <th style="border: 1px solid #333; padding: 8px;">Email</th>
                <th style="border: 1px solid #333; padding: 8px;">Gender</th>
                <th style="border: 1px solid #333; padding: 8px;">Birthday</th>
                <th style="border: 1px solid #333; padding: 8px;">Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $loop->iteration }}</td>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $student->name }}</td>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $student->classroom->name }}</td>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $student->email }}</td>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $student->gender }}</td>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $student->birthday }}</td>
                    <td style="border: 1px solid #333; padding: 8px;">{{ $student->alamat }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-admin.layout>

<!DOCTYPE html>
<html lang="en">
<head>

    @vite('resources/css/app.css')

</head>

<body class="bg-gray-100 p-10">

    <h1 class="text-4xl font-bold mb-10">
        Consultation Data
    </h1>

    <div class="bg-white rounded-3xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-black text-white">

                <tr>

                    <th class="p-5 text-left">Name</th>
                    <th class="p-5 text-left">Email</th>
                    <th class="p-5 text-left">Phone</th>
                    <th class="p-5 text-left">Message</th>

                </tr>

            </thead>

            <tbody>

                @foreach($data as $item)

                <tr class="border-b">

                    <td class="p-5">{{ $item->name }}</td>
                    <td class="p-5">{{ $item->email }}</td>
                    <td class="p-5">{{ $item->phone }}</td>
                    <td class="p-5">{{ $item->message }}</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</body>
</html>
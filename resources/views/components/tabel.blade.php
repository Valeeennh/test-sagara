<div class="overflow-x-auto flex justify-center items-center h-screen" >
    <table class="table-auto w full border-collapse border border-gray-300">
        <thead>
            <tr>
                <th class="border border-gray-300 px-4 py-2">Name</th>
                <th class="border border-gray-300 px-4 py-2">Email</th>
                <th class="border border-gray-300 px-4 py-2">Role</th>
                 <th class="border border-gray-300 px-4 py-2">action</th>
                 <th class="border border-gray-300 px-4 py-2"> Tambah Data </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                
            @endforeach
            <tr>
                <td class="border border-gray-300 px-4 py-2">John Doe</td>
                <td class="border border-gray-300 px-4 py-2">John Doe</td>
                <td class="border border-gray-300 px-4 py-2">John Doe</td>
                <td class="border border-gray-300 px-4 py-2">edit / hapus </td>
                <td class="border border-gray-300 px-4 py-2">
                <button class="bg-red" href="/tambahdata"> Tambah</button>
                </td>
            </tr>
        </tbody>
    </table>
    <!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->
</div>
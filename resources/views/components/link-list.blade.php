<div id="createPopup"
     class="fixed top-0 left-0 w-full h-full flex items-center justify-center bg-gray-100 bg-opacity-50 hidden"
     style="z-index: 999;">
    <div class="bg-white rounded-lg p-8 shadow-lg flex flex-col w-full max-w-lg">

        <h1 class="text-2xl font-bold mb-4">Add New Link</h1>

        <div>
            <input type="text" name="link" placeholder="Enter Link" class="border rounded-md px-3 py-2 mb-4 w-full">

            <div class="flex justify-end">
                <button type="button" onclick="hidePopup('createPopup')"
                        class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel
                </button>
                <button type="button" onclick="saveEntry()"
                        class="px-4 py-2 rounded bg-blue-500 text-white hover:bg-blue-700">Save
                </button>
            </div>
        </div>
    </div>
</div>

<div id="deletePopup"
     class="fixed top-0 left-0 w-full h-full flex items-center justify-center bg-gray-100 bg-opacity-50 hidden"
     style="z-index: 999;">
    <div class="bg-white rounded-lg p-8 shadow-lg flex flex-col" style="width: 90%; max-width: 600px;">

        <h1 class="text-2xl font-bold mb-4">Confirm Deletion</h1>
        <p>Are you sure you want to remove this link?</p>

        <div class="flex justify-end mt-4">
            <button onclick="hidePopup('deletePopup')"
                    class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel
            </button>
            <button onclick="deleteEntryConfirmed()" class="px-4 py-2 rounded bg-red-500 text-white hover:bg-red-700">
                Delete
            </button>
        </div>
    </div>
</div>

<div class="fixed top-0 left-0 w-full h-full flex-col flex items-center justify-center bg-gray-100 bg-opacity-50">
    <div class="flex justify-end items-center mb-4" style="width: 90%; max-width: 1200px;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="bg-red-500 hover:bg-red-600 focus:outline-none focus:bg-red-600 text-white px-4 py-2 rounded">
                Logout
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg p-8 shadow-lg flex flex-col"
         style="width: 90%; max-width: 1200px; height: 90%; max-height: 600px;">

        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Server Checker Management</h1>
            <button onclick="showPopup('createPopup')"
                    class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700">Add
            </button>
        </div>

        <table class="w-full bg-white shadow-md rounded my-6">
            <thead>
            <tr class="border-b">
                <th class="text-left p-3 px-5">ID</th>
                <th class="text-left p-3 px-5">Link</th>
                <th class="text-left p-3 px-5">Active</th>
                <th class="text-left p-3 px-5">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($list as $row)
                <tr class="border-b hover:bg-gray-100" data-id="{{$row->id}}">
                    <td class="p-3 px-5">{{ $row->id }}</td>
                    <td class="p-3 px-5">{{ $row->link }}</td>
                    @if($row->active===null)
                        <td class="p-3 px-5">{{ 'Unchecked Before' }}</td>
                    @else
                        <td class="p-3 px-5">{{ $row->active ? 'Yes' : 'No' }}</td>
                    @endif
                    <td class="p-3 px-5">
                        <button onclick="showDeletePopup('{{ $row->id }}')" class="text-red-500 hover:text-red-700">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    function showPopup(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function hidePopup(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function showDeletePopup(id) {
        document.getElementById('deletePopup').dataset.entryId = id;
        showPopup('deletePopup');
    }

    function saveEntry() {
        const link = document.querySelector("[name='link']").value;

        fetch("{{ route('admin.create-server-link') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({link: link})
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                const id = data.id;

                document.querySelector("table tbody").insertAdjacentHTML("afterbegin",
                    `<tr class="border-b hover:bg-gray-100" data-id="${id}">
                        <td class="p-3 px-5">${id}</td>
                        <td class="p-3 px-5">${link}</td>
                        <td class="p-3 px-5">Unchecked Before</td>
                        <td class="p-3 px-5">
                            <button onclick="showDeletePopup(${id})" class="text-red-500 hover:text-red-700">Delete</button>
                        </td>
                    </tr>`);

                document.querySelector('input[name="link"]').value = "";
                hidePopup('createPopup');
            })
            .catch(error => {
                console.error('There has been a problem with your fetch operation:', error);
            });
    }

    function deleteEntryConfirmed() {
        const id = document.getElementById('deletePopup').dataset.entryId;

        // Execute asynchronous deletion request
        fetch("{{ route('admin.delete-server-link') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({id: id})
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                document.querySelector(`[data-id='${id}']`).remove();
                hidePopup('deletePopup');
            })
            .catch(error => {
                console.error('There has been a problem with your fetch operation:', error);
            });
    }
</script>

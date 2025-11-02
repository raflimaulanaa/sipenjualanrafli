@extends('dashboard.layouts.main')

@section('container')
<header class="bg-white shadow">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Cart</h1>
        @if (session('error'))
            <p>{{ session('error') }}</p>
        @endif
    </div>
</header>


<section class="bg-white py-8 antialiased dark:bg-gray-900 md:py-16">
    <div class="mx-auto max-w-screen-xl px-4 2xl:px-0">
        <div class="mx-auto max-w-6xl">
            <div class="mt-6 sm:mt-8 lg:flex lg:items-start lg:gap-12">
                <form action="{{ route('transaksi.store') }}" method="post"
                    class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-6 lg:max-w-xl lg:p-8">
                    @csrf
                    <div class="mb-6 grid grid-cols-2 gap-4">
                        <div class="col-span-2 sm:col-span-1">
                            <label for="kode_barang" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">
                                Kode Barang</label>
                            <input type="text" id="kode_barang" name="barang_id"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500" required />
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="jumlah"
                                class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Jumlah
                            </label>
                            <input type="number" id="jumlah" name="jumlah"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500" required />
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <label for="bayar" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Bayar</label>
                            <input type="number" id="bayar" name="bayar"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500" required />
                        </div>
                
                        <div class="col-span-2 sm:col-span-1">
                            <label for="kembalian" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Kembalian</label>
                            <input type="text" id="kembalian" name="kembalian" readonly
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500" />
                        </div>
                        
                    </div>
                    <button type="submit"
                        class="flex w-full items-center justify-center rounded-lg bg-primary-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-colors-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:bg-colors-primary-600 dark:hover:bg-colors-primary-700 dark:focus:ring-primary-800">Pay
                    </button>
                </form>

                <!-- Display Cart Items -->
                <div class="flex flex-col w-full">

                <div class="mt-6 grow sm:mt-8 lg:mt-0">
                    <div
                        class="space-y-4 rounded-lg border shadow-md border-gray-100 bg-gray-50 p-6 dark:border-gray-700 dark:bg-gray-800">
                        <div class="space-y-2">
                            <dl class="flex items-center justify-between gap-4">
                                <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Nama Barang</dt>
                                <dd id="nama_barang" class="text-base font-medium text-gray-900 dark:text-white"></dd>
                            </dl>
                            {{-- <dl class="flex items-center justify-between gap-4">
                                <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Jumlah</dt>
                                <dd id="jumlah" class="text-base font-medium text-green-500"></dd>
                            </dl> --}}
                            <dl class="flex items-center justify-between gap-4">
                                <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Harga per Item</dt>
                                <dd id="harga_jual" class="text-base font-medium text-gray-900 dark:text-white"></dd>
                            </dl>
                            <dl class="flex items-center justify-between gap-4">
                                <dt class="text-base font-normal text-gray-500 dark:text-gray-400">Total Harga</dt>
                                <dd class="text-base font-medium text-gray-900 dark:text-white total-harga" data-harga="" id="total"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>                
            </div>
        </div>
    </div>
</section>

<section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
    <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
      <!-- Start coding here -->
      <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
              <tr>
                <th scope="col" class="px-4 py-3">Kode Barang</th>
                <th scope="col" class="px-4 py-3">Product name</th>
                <th scope="col" class="px-4 py-3">Jumlah Beli</th>
                <th scope="col" class="px-4 py-3">Total</th>
                <th scope="col" class="px-4 py-3">Tanggal Dibuat</th>
                <th scope="col" class="px-4 py-3">Hapus</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($dataTransaksi as $trs)
              <tr class="border-b dark:border-gray-700">
                <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">{{$trs->barang_id}}</th>
                <td class="px-4 py-3">{{ optional($trs->barang)->nama_barang }}</td>
                <td class="px-4 py-3">{{ $trs->jumlah }}</td>
                <td class="px-4 py-3">{{ $trs->bayar }}</td>
                <td class="px-4 py-3">{{ $trs->created_at->diffForHumans() }}</td>
                <td class="px-4 py-3">
                    <form action="{{ route('transaksi.destroy', $trs->id) }}" method="post">
                        @method('delete')
                        @csrf
                        <button type="submit">
                            <svg class="w-6 h-6 text-red-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/>
                          </svg>
                        </button>
                    </form>
                  </td>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/datepicker.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const jumlahInput = document.getElementById('jumlah');
    const totalHargaElement = document.querySelector('.total-harga');
    const bayarInput = document.getElementById('bayar');
    const kembalianInput = document.getElementById('kembalian');
    const kodeBarangInput = document.getElementById("kode_barang")
    let hargaJual = 0; // Menyimpan harga jual dari barang

    // Event listener untuk input kode_barang
    kodeBarangInput.addEventListener('input', () => {
        const kodeBarang = kodeBarangInput.value;
        const jumlah = parseFloat(jumlahInput.value) || 0;

        if (kodeBarang) {
            fetch(`/barang/?kode_barang=${kodeBarang}`)
                .then(response => response.json())
                .then(data => {
                console.log(data);
                
                    hargaJual = data.harga_jual; // Menyimpan harga jual barang
                    document.getElementById('nama_barang').textContent = data.nama_barang;
                    document.getElementById('harga_jual').textContent = hargaJual;

                    const total = hargaJual * jumlah;
                    document.getElementById('total').textContent = total.toFixed(2); // Format ke 2 desimal
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
    });

    // Event listener untuk input jumlah
    jumlahInput.addEventListener('input', () => {
        const jumlah = parseFloat(jumlahInput.value) || 0; 
        const total = hargaJual * jumlah;
        document.getElementById('jumlah').textContent = jumlah;
        document.getElementById('total').textContent = total.toFixed(2); // Update total harga
    });

    // Event listener untuk input bayar
    bayarInput.addEventListener('input', () => {
        const bayar = parseFloat(bayarInput.value) || 0;
        const totalHarga = parseFloat(totalHargaElement.textContent) || 0;
        const kembalian = bayar - totalHarga;
        kembalianInput.value = kembalian >= 0 ? kembalian.toFixed(2) : kembalian; // Update kembalian
    });
});

</script>
@endsection

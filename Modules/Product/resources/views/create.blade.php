<x-layout.default>

    <div class="pt-5 grid grid-cols-12 lg:grid-cols-12">

        <div class="panel">
            <h3 class="text-lg font-bold mb-5">افزودن محصول جدید</h3>

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="flex items-center p-3.5 rounded text-danger bg-danger-light dark:bg-danger-dark-light mb-3">
                        <span class="ltr:pr-2 rtl:pl-2">{{ $error }}</span>
                    </div>
                @endforeach
            @endif

            <form action="{{ route('products.store') }}" method="POST" class="space-y-5">

            @csrf

                <div>
                    <label for="name">نام محصول</label>
                    <input name="name" id="name" type="text" class="form-input" required />
                </div>

                <div>
                    <label for="sku">کد SKU</label>
                    <input name="sku" id="sku" type="text" class="form-input" required />
                </div>

                <div>
                    <label for="price">قیمت</label>
                    <input name="price" id="price" type="number" class="form-input" required />
                </div>

                <div>
                    <label for="stock">تعداد موجودی</label>
                    <input name="stock" id="stock" type="number" class="form-input" required />
                </div>

                <div>
                    <label for="description">توضیحات</label>
                    <textarea name="description" id="description" rows="3" class="form-textarea"></textarea>
                </div>

                <button type="submit" class="btn btn-primary mt-6">
                    ثبت محصول
                </button>
            </form>

        </div>

    </div>

</x-layout.default>

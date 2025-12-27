<x-layout.default>

    <div x-data="form">
        <div class="pt-5 grid grid-cols-12 lg:grid-cols-12">

            <div class="panel">

                <div class="mb-5">
                    <form class="space-y-5"
                          method="POST"
                          action="{{ route('products.update', $product->id) }}">

                        @csrf
                        @method('PUT')


                        <div>
                            <label for="name">نام محصول</label>
                            <input id="name"
                                   name="name"
                                   type="text"
                                   class="form-input"
                                   value="{{ old('name', $product->name) }}"
                                   required />
                            @error('name')
                            <span class="text-danger text-sm mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="sku">کد SKU</label>
                            <input id="sku"
                                   name="sku"
                                   type="text"
                                   class="form-input"
                                   value="{{ old('sku', $product->sku) }}"
                                   required />
                            @error('sku')
                            <span class="text-danger text-sm mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="price">قیمت</label>
                            <input id="price"
                                   name="price"
                                   type="number"
                                   class="form-input"
                                   value="{{ old('price', $product->price) }}"
                                   required />
                            @error('price')
                            <span class="text-danger text-sm mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="stock">تعداد موجودی</label>
                            <input id="stock"
                                   name="stock"
                                   type="number"
                                   class="form-input"
                                   value="{{ old('stock', $product->stock) }}"
                                   required />
                            @error('stock')
                            <span class="text-danger text-sm mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="description">توضیحات</label>
                            <textarea id="description"
                                      name="description"
                                      rows="3"
                                      class="form-textarea">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                            <span class="text-danger text-sm mt-2">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn btn-primary !mt-6">
                            بروزرسانی محصول
                        </button>

                    </form>
                </div>

            </div>
        </div>
    </div>

</x-layout.default>

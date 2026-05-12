@foreach ($years as $year)
    <div class="border mb-3 p-2 rounded">
        <div class="d-flex justify-content-between align-items-center">
            <strong>{{ $year->year }}</strong>
            <a href="javascript:void(0);"
               class="text-danger remove-part-year"
               data-year-id="{{ $year->id }}"
               data-part-id="{{ $part_desc_id }}"
               data-manufacturer-id="{{ $manufacturer_id }}"
               title="Remove from Year">
                <i class="fa fa-trash"></i>
            </a>
        </div>
        <ul class="mt-2 list-unstyled mb-0">
            @foreach ($year->models as $model)
                <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                    <span>{{ $model->name }}</span>
                    <a href="javascript:void(0);"
                       class="text-warning remove-part-model"
                       data-model-id="{{ $model->id }}"
                       data-part-id="{{ $part_desc_id }}"
                       data-manufacturer-id="{{ $manufacturer_id }}"
                       title="Remove from Model">
                        <i class="fa fa-times-circle"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endforeach

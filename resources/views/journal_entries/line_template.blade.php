<template id="line-template">
<tr>
    <td>
        <select name="lines[__INDEX__][account_id]" class="form-control" required>
            <option value="">اختر الحساب</option>
            @foreach($accounts as $acc)
                <option value="{{ $acc->id }}">
                    {{ $acc->code }} - {{ $acc->name }}
                </option>
            @endforeach
        </select>
    </td>

    <td>
        <input type="text" name="lines[__INDEX__][description]" class="form-control">
    </td>

    <td>
        <input type="number" step="0.01" name="lines[__INDEX__][debit]"
               class="form-control text-center debit-input" value="0">
    </td>

    <td>
        <input type="number" step="0.01" name="lines[__INDEX__][credit]"
               class="form-control text-center credit-input" value="0">
    </td>

    <td>
        <input type="text" name="lines[__INDEX__][currency_code]"
               class="form-control text-center" value="YER">
    </td>

    <td>
        <input type="number" step="0.000001" name="lines[__INDEX__][exchange_rate]"
               class="form-control text-center" value="1">
    </td>

    <td class="text-center">
        <button type="button" class="btn btn-danger btn-sm" onclick="removeLine(this)">
            <i class="fa fa-trash"></i>
        </button>
    </td>
</tr>
</template>

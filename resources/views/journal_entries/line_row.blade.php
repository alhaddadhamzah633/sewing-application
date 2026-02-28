<tr>
    <td>
        <select name="lines[{{ $index }}][account_id]" class="form-control" required>
            <option value="">اختر الحساب</option>
            @foreach($accounts as $acc)
                <option value="{{ $acc->id }}" {{ isset($line) && $line->account_id == $acc->id ? 'selected' : '' }}>
                    {{ $acc->code }} - {{ $acc->name }}
                </option>
            @endforeach
        </select>
    </td>

    <td>
        <input type="text" name="lines[{{ $index }}][description]" class="form-control"
               value="{{ $line->description ?? '' }}">
    </td>

    <td>
        <input type="number" step="0.01" name="lines[{{ $index }}][debit]" class="form-control text-center debit-input"
               value="{{ $line->debit ?? 0 }}">
    </td>

    <td>
        <input type="number" step="0.01" name="lines[{{ $index }}][credit]" class="form-control text-center credit-input"
               value="{{ $line->credit ?? 0 }}">
    </td>

    <td>
        <input type="text" name="lines[{{ $index }}][currency_code]" class="form-control text-center"
               value="{{ $line->currency_code ?? 'YER' }}">
    </td>

    <td>
        <input type="number" step="0.000001" name="lines[{{ $index }}][exchange_rate]"
               class="form-control text-center"
               value="{{ $line->exchange_rate ?? 1 }}">
    </td>

    <td class="text-center">
        <button type="button" class="btn btn-danger btn-sm" onclick="removeLine(this)">
            <i class="fa fa-trash"></i>
        </button>
    </td>
</tr>

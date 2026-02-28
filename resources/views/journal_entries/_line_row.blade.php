<tr>

    <td>
        <select name="lines[account_id][]" class="form-control">
            @foreach($accounts as $acc)
                <option value="{{ $acc->id }}"
                    @selected(isset($line) && $line->account_id == $acc->id)>
                    {{ $acc->code }} - {{ $acc->name }}
                </option>
            @endforeach
        </select>
    </td>

    <td>
        <input type="text" name="lines[description][]" class="form-control"
               value="{{ $line->description ?? '' }}">
    </td>

    <td>
        <select name="lines[currency_code][]" class="form-control">
            @foreach($currencies as $cur)
                <option value="{{ $cur->code }}"
                    @selected(isset($line) && $line->currency_code == $cur->code)>
                    {{ $cur->code }}
                </option>
            @endforeach
        </select>
    </td>

    <td>
        <input type="number" step="0.0001" name="lines[exchange_rate][]" class="form-control"
               value="{{ $line->exchange_rate ?? 1 }}">
    </td>

    <td>
        <input type="number" step="0.01" name="lines[debit][]" class="form-control"
               value="{{ $line->debit ?? '' }}">
    </td>

    <td>
        <input type="number" step="0.01" name="lines[credit][]" class="form-control"
               value="{{ $line->credit ?? '' }}">
    </td>

    <td>
        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()">حذف</button>
    </td>

</tr>

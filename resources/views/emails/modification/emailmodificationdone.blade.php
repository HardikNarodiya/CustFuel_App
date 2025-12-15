@include('layouts.head')
@component('mail::message')
    <h4>Modification Data Details</h4>
    @if ($flag == 11)
        <!-- Outer table wrapper -->
        <div
            style="overflow-x: auto; display: block; -webkit-overflow-scrolling: touch; width: 100%; border: 1px solid #ddd; border-radius: 5px; background-color: #f9f9f9; padding: 10px;">
            <table class="table table-bordered  table-striped table-sm"
                style="border-collapse: collapse; width: 100%; font-family: 'Arial', sans-serif; font-size: 14px; color: #333; background-color: #fff; "
                cellspacing="0" cellpadding="0">
                <thead>
                    <tr style="background-color: #007BFF; color: white; font-weight: bold;">
                        <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Site Id
                        </th>
                        <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Shift Id
                        </th>
                        <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Product
                        </th>
                        <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Old
                            Attendant</th>
                        <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">New
                            Attendant</th>
                        <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Remark
                        </th>
                        <th class="text-nowrap" style="border: 1px solid #ddd; padding: 12px; text-align: center;">Done By
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr style="background-color: #ffffff; border-bottom: 1px solid #ddd;">
                            <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                {{ $item["Site_Id"] }}</td>
                            <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                {{ $item['Shift_Id'] }}</td>
                            <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                {{ $item['Product'] }}</td>
                            <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                {{ $item['Old_Attendant'] }}</td>
                            <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                {{ $item['New_Attendant'] }}</td>
                            <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                {{ $item['Remarks'] }}</td>
                            <td class="text-nowrap" style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                {{ $item['Created_By'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    <style>
        @media only screen and (max-width: 600px) {
            table {
                width: 100% !important;
                table-layout: fixed;
            }

            th,
            td {
                display: block;
                width: 100% !important;
                text-align: left !important;
                box-sizing: border-box;
            }

            th {
                background-color: #007BFF;
                color: white;
                text-align: center;
            }

            tr {
                margin-bottom: 15px;
                display: block;
            }
        }
    </style>
@endcomponent

@csrf
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">First Name *</label>
        <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $employee->first_name ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Last Name *</label>
        <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $employee->last_name ?? '') }}" required>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone ?? '') }}">
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Company *</label>
        <select name="company_id" class="form-select" required>
            <option value="">Select Company</option>
            @foreach($companies as $company)
                <option value="{{ $company->id }}" @selected(old('company_id', $employee->company_id ?? '') == $company->id)>
                    {{ $company->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Manager</label>
        <select name="manager_id" class="form-select">
            <option value="">No Manager</option>
            @foreach($employees as $manager)
                <option value="{{ $manager->id }}" @selected(old('manager_id', $employee->manager_id ?? '') == $manager->id)>
                    {{ $manager->first_name }} {{ $manager->last_name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Country</label>
        <select name="country" id="country" class="form-select" data-selected="{{ old('country', $employee->country ?? '') }}">
            <option value="">Select Country</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">State</label>
        <select name="state" id="state" class="form-select" data-selected="{{ old('state', $employee->state ?? '') }}">
            <option value="">Select State</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">City</label>
        <select name="city" id="city" class="form-select" data-selected="{{ old('city', $employee->city ?? '') }}">
            <option value="">Select City</option>
        </select>
    </div>
</div>

@push('scripts')
<script>
    const UNIVERSAL_TUTORIAL_BASE_URL = 'https://www.universal-tutorial.com/api';
    const UNIVERSAL_TUTORIAL_TOKEN = '{{ config('services.universal_tutorial.api_token') }}';
    const UNIVERSAL_TUTORIAL_EMAIL = '{{ config('services.universal_tutorial.user_email') }}';

    function fetchWithAuth(url) {
        return $.ajax({
            url: url,
            method: 'GET',
            headers: {
                'Authorization': 'Bearer ' + UNIVERSAL_TUTORIAL_TOKEN,
                'Accept': 'application/json',
                'api-token': UNIVERSAL_TUTORIAL_TOKEN,
                'user-email': UNIVERSAL_TUTORIAL_EMAIL,
            }
        });
    }

    function loadCountries() {
        fetchWithAuth(UNIVERSAL_TUTORIAL_BASE_URL + '/countries/')
            .done(function (data) {
                const $country = $('#country');
                const selected = $country.data('selected');

                $country.empty().append('<option value="">Select Country</option>');
                data.forEach(function (item) {
                    const isSelected = selected && selected === item.country_name ? 'selected' : '';
                    $country.append('<option value="' + item.country_name + '" ' + isSelected + '>' + item.country_name + '</option>');
                });

                if (selected) {
                    loadStates(selected);
                }
            });
    }

    function loadStates(countryName) {
        fetchWithAuth(UNIVERSAL_TUTORIAL_BASE_URL + '/states/' + encodeURIComponent(countryName))
            .done(function (data) {
                const $state = $('#state');
                const selected = $state.data('selected');

                $state.empty().append('<option value="">Select State</option>');
                data.forEach(function (item) {
                    const isSelected = selected && selected === item.state_name ? 'selected' : '';
                    $state.append('<option value="' + item.state_name + '" ' + isSelected + '>' + item.state_name + '</option>');
                });

                if (selected) {
                    loadCities(selected);
                }
            });
    }

    function loadCities(stateName) {
        fetchWithAuth(UNIVERSAL_TUTORIAL_BASE_URL + '/cities/' + encodeURIComponent(stateName))
            .done(function (data) {
                const $city = $('#city');
                const selected = $city.data('selected');

                $city.empty().append('<option value="">Select City</option>');
                data.forEach(function (item) {
                    const isSelected = selected && selected === item.city_name ? 'selected' : '';
                    $city.append('<option value="' + item.city_name + '" ' + isSelected + '>' + item.city_name + '</option>');
                });
            });
    }

    $(document).ready(function () {
        if (UNIVERSAL_TUTORIAL_TOKEN && UNIVERSAL_TUTORIAL_EMAIL) {
            loadCountries();

            $('#country').on('change', function () {
                const country = $(this).val();
                $('#state').data('selected', '');
                $('#city').data('selected', '');
                if (country) {
                    loadStates(country);
                } else {
                    $('#state').empty().append('<option value="">Select State</option>');
                    $('#city').empty().append('<option value="">Select City</option>');
                }
            });

            $('#state').on('change', function () {
                const state = $(this).val();
                $('#city').data('selected', '');
                if (state) {
                    loadCities(state);
                } else {
                    $('#city').empty().append('<option value="">Select City</option>');
                }
            });
        }
    });
</script>
@endpush

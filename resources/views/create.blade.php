<h1>Create Prisoner</h1>


<form action="/prisoners" method="post">
    @csrf
    <input type="text" name="first_name" placeholder="First Name">
    <input type="text" name="last_name" placeholder="Last Name">
    <input type="text" name="national_id" placeholder="National ID">
    <input type="text" name="prisoner_number" placeholder="Prisoner Number">
    <input type="text" name="prisoner_card_id" placeholder="Prisoner Card ID">
    <input type="text" name="phone_number" placeholder="Phone Number">
    <input type="date" name="date_of_birth" placeholder="Date of Birth">
    <label>
        <input type="checkbox" name="is_active" value="1">
        Active
    </label>
    <input type="date" name="entry_date" placeholder="Entry Date">
    <input type="submit" value="Create">
</form>
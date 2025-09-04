/* public/assets/js/form.js */
$(function() {
  let expIndex = 0, eduIndex = 0, refIndex = 0;

  function experienceTemplate(i) {
    return `
      <div class="form-repeatable">
        <button type="button" class="btn btn-sm btn-danger remove-item">Remover</button>
        <input type="text" name="experiences[${i}][company]" class="form-control mb-2" placeholder="Empresa">
        <input type="text" name="experiences[${i}][role]" class="form-control mb-2" placeholder="Cargo">
      </div>`;
  }

  function educationTemplate(i) {
    return `
      <div class="form-repeatable">
        <button type="button" class="btn btn-sm btn-danger remove-item">Remover</button>
        <input type="text" name="education[${i}][course]" class="form-control mb-2" placeholder="Curso">
        <input type="text" name="education[${i}][institution]" class="form-control mb-2" placeholder="Instituição">
      </div>`;
  }

  function referenceTemplate(i) {
    return `
      <div class="form-repeatable">
        <button type="button" class="btn btn-sm btn-danger remove-item">Remover</button>
        <input type="text" name="references[${i}][name]" class="form-control mb-2" placeholder="Nome">
        <input type="text" name="references[${i}][contact]" class="form-control mb-2" placeholder="Contato">
      </div>`;
  }

  $('#addExperience').click(function() {
    $('#experienceList').append(experienceTemplate(expIndex++));
  });
  $('#addEducation').click(function() {
    $('#educationList').append(educationTemplate(eduIndex++));
  });
  $('#addReference').click(function() {
    $('#referenceList').append(referenceTemplate(refIndex++));
  });

  $(document).on('click', '.remove-item', function() {
    $(this).closest('.form-repeatable').remove();
  });
});
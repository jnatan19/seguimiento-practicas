  <style>
    /*   body {
          background-color: #f9f9fb;
          font-family: 'Segoe UI', sans-serif;
          color: #333;
      } */

      /* .content-wrapper {
          padding: 30px;
      } */

      .profile-card {
          background-color: #fff;
          border-radius: 12px;
          box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
          padding: 30px;
      }

      .profile-header img {
          border-radius: 50%;
          width: 110px;
          height: 110px;
          object-fit: cover;
      }

      .profile-header h3 {
          font-weight: 600;
      }

      .profile-header p {
          margin: 3px 0;
          font-size: 15px;
          color: #555;
      }

      .section-title {
          font-weight: 600;
          font-size: 18px;
          margin-top: 25px;
          margin-bottom: 10px;
          color: #0d6efd;
      }

      .chip {
          display: inline-block;
          background-color: #e7f1ff;
          color: #0d6efd;
          border-radius: 50px;
          padding: 5px 15px;
          margin: 4px;
          font-size: 14px;
      }

      .profile-section {
          border-top: 1px solid #eee;
          margin-top: 20px;
          padding-top: 15px;
      }

      ul.custom-list {
          list-style: none;
          padding-left: 0;
      }

      ul.custom-list li {
          margin-bottom: 8px;
      }

      a.link-add {
          color: #0d6efd;
          text-decoration: none;
          font-size: 15px;
      }

      a.link-add:hover {
          text-decoration: underline;
      }

      .progress-circle {
          width: 55px;
          height: 55px;
          border-radius: 50%;
          background: conic-gradient(#0d6efd 89%, #e0e0e0 89%);
          display: flex;
          align-items: center;
          justify-content: center;
          color: #0d6efd;
          font-weight: 600;
          font-size: 16px;
          margin-top: 20px;
      }
  </style>
  </head>
  <div class="content-wrapper">
      <section class="content">
          <div class="row">
              <div class="panel panel-default">
                  <div class="panel-heading">
                      <strong>
                          <b>Perfil</b>
                      </strong>
                  </div>
                  <div class="box">
                      <div class="box-body">
                          <div class="profile-card">
                              <!-- Encabezado -->
                              <div class="row profile-header align-items-center">
                                  <div class="col-md-2 text-center">
                                      <img src="foto_perfil.jpg" alt="Foto de perfil">
                                  </div>
                                  <div class="col-md-10">
                                      <h3>Mayha Michell Urueta Manotas</h3>
                                      <p><i class="fa-solid fa-envelope me-2"></i>mayhaurueta15@gmail.com</p>
                                      <p><i class="fa-solid fa-phone me-2"></i>+57 3023677671</p>
                                  </div>
                              </div>

                              <!-- Perfil -->
                              <div class="profile-section">
                                  <h5 class="section-title">Perfil</h5>
                                  <p>
                                      Estudiante de Administración de Empresas, técnica en Procesos Empresariales y estudiante de Gestión Empresarial.
                                      Bachiller con énfasis en emprendimiento. Cuenta con experiencia en atención al cliente y manejo de registros
                                      adquirida en prácticas sociales en biblioteca y empresa. Se destaca por su responsabilidad, actitud de servicio
                                      y habilidades comunicativas.
                                  </p>
                              </div>

                              <!-- Experiencia -->
                              <div class="profile-section">
                                  <h5 class="section-title">Mis experiencias profesionales</h5>
                                  <p><b>Auxiliar de biblioteca</b> <br>
                                      Biblioteca Julio Florez Roa <br>
                                      Marzo 2022 - Julio 2022
                                  </p>
                                  <a href="#" class="link-add"><i class="fa-solid fa-plus"></i> Añadir nueva experiencia</a>
                              </div>

                              <!-- Estudios -->
                              <div class="profile-section">
                                  <h5 class="section-title">Mis estudios</h5>
                                  <ul class="custom-list">
                                      <li><b>Corporación Universitaria Americana</b> – Carrera tecnológica (Febrero 2025 - Junio 2025)</li>
                                      <li><b>Corporación Universitaria Americana</b> – Carrera técnica (Junio 2023 - Agosto 2024)</li>
                                      <li><b>Institución educativa Nuestra Señora del Tránsito</b> – Bachillerato (Enero 2016 - Diciembre 2022)</li>
                                  </ul>
                                  <a href="#" class="link-add"><i class="fa-solid fa-plus"></i> Añadir más estudios</a>
                              </div>

                              <!-- Idiomas y habilidades -->
                              <div class="profile-section">
                                  <div class="row">
                                      <div class="col-md-6">
                                          <h5 class="section-title">Idiomas</h5>
                                          <span class="chip">Español - Nativo</span>
                                          <span class="chip">Portugués - Básico</span>
                                      </div>
                                      <div class="col-md-6">
                                          <h5 class="section-title">Conocimientos y habilidades</h5>
                                          <p><b>Conocimientos técnicos:</b></p>
                                          <div>
                                              <span class="chip">Microsoft Excel</span>
                                              <span class="chip">Atención al cliente</span>
                                              <span class="chip">Elaboración de informes</span>
                                              <span class="chip">Diseño</span>
                                              <span class="chip">Administración</span>
                                          </div>
                                          <p class="mt-2"><b>Habilidades interpersonales:</b></p>
                                          <div>
                                              <span class="chip">Responsabilidad</span>
                                              <span class="chip">Empatía</span>
                                              <span class="chip">Sentido de pertenencia</span>
                                              <span class="chip">Orientación al logro</span>
                                          </div>
                                      </div>
                                  </div>
                              </div>

                              <!-- Movilidad y documentos -->
                              <div class="profile-section">
                                  <div class="row">
                                      <div class="col-md-6">
                                          <h5 class="section-title">Desplazamiento y movilidad</h5>
                                          <ul class="custom-list">
                                              <li><i class="fa-regular fa-circle-check text-primary me-2"></i>Disponibilidad para viajar</li>
                                              <li><i class="fa-regular fa-circle-check text-primary me-2"></i>Disponibilidad para cambiar de residencia</li>
                                              <li><i class="fa-regular fa-circle-xmark text-danger me-2"></i>No tengo vehículo propio</li>
                                          </ul>
                                      </div>
                                      <div class="col-md-6">
                                          <h5 class="section-title">Documentos adjuntos</h5>
                                          <p><a href="#" class="text-primary"><i class="fa-solid fa-file-pdf me-2"></i>HVMAYHAURUETA_2025130.pdf</a></p>
                                          <button class="btn btn-outline-primary mt-2"><i class="fa-solid fa-upload me-1"></i> Subir o modificar documentos</button>
                                      </div>
                                  </div>
                              </div>

                              <!-- Barra circular -->
                              <div class="d-flex justify-content-center">
                                  <div class="progress-circle">89%</div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
  </div>
  </section>
  </div>
La carpeta del proyecto tiene la estrucctura: 
📁 CRM Agencia de Viajes

├── 01. PRD
│   ├── Visión del Producto
│   ├── Objetivos
│   ├── KPIs
│   ├── Alcance
│   ├── Roles
│   ├── Customer Journey
│   └── Roadmap
│
├── 02. UX
│   ├── Personas
│   ├── User Journey
│   ├── User Flows
│   ├── Arquitectura de Información
│   └── Wireframes
│
├── 03. Funcional
│   ├── Módulos
│   ├── Historias de Usuario
│   ├── Casos de Uso
│   ├── Reglas de Negocio
│   ├── Validaciones
│   └── Criterios de Aceptación
│
├── 04. Datos
│   ├── Modelo Entidad Relación
│   ├── Catálogos
│   ├── Parámetros
│   └── Permisos
│
├── 05. Integraciones
│   ├── WhatsApp
│   ├── Email
│   ├── Pasarela de Pago
│   ├── APIs
│   └── Automatizaciones
│
├── 06. Desarrollo
│   ├── Sprint 1
│   ├── Sprint 2
│   ├── Sprint 3
│   └── MVP	


========================================================

contexto: 


Sí. Hice una validación comparando **el entregable que generé** contra el documento PDF que adjuntaste (que parece ser la versión objetivo o de referencia). En términos generales, el nivel de alineación es **muy alto (≈95%)**, pero identifiqué algunos **GAPs** que conviene incorporar para que el análisis quede completamente alineado al documento.

## Resumen de validación

| Sección                 | Alineación | Observación                                                                              |
| ----------------------- | ---------- | ---------------------------------------------------------------------------------------- |
| Insights de negocio     | ✅ 100%     | Se cubren los mismos pain points y objetivos.                                            |
| Roles y permisos        | ✅ 95%      | Los roles coinciden; faltan algunos elementos específicos en las vistas de cada rol.     |
| Flujo End-to-End        | ✅ 95%      | El flujo es correcto, pero faltan algunas decisiones de negocio específicas.             |
| Arquitectura de módulos | ✅ 100%     | Coincide con la estructura del documento.                                                |
| Backlog comercial       | ✅ 100%     | Incluye las tareas principales del documento.                                            |
| Gobernanza              | ✅ 100%     | Está alineada con la revisión trimestral, versionado y notificaciones.                   |
| Quick Wins              | ✅ 90%      | Coinciden dos de los tres; falta enfatizar uno relacionado con oportunidades inactivas.  |

---

# GAP 1. Omnicanalidad (Importante)

En el PDF se enfatiza que el historial del cliente debe integrar todos los canales de contacto:

* Web
* WhatsApp
* Llamadas
* Atención manual

Esto aparece como una necesidad explícita del negocio. 

### Mi documento

Solo menciona los canales de entrada del lead.

### Debería agregarse

**Requerimiento funcional**

> El CRM deberá consolidar todas las interacciones provenientes de Web, WhatsApp, llamadas telefónicas, redes sociales y atención presencial dentro de una única ficha del cliente.

---

# GAP 2. Tipología de oportunidades

En el flujo del PDF aparece una decisión importante:

> ¿FIT, Grupo, Corporativo o Familiar? 

Yo no la incorporé.

### Conviene agregar una clasificación comercial:

* FIT (viajero individual)
* Pareja
* Familiar
* Grupo
* Corporativo
* Escolar
* Incentivos

Esto permite personalizar el proceso comercial.

---

# GAP 3. Probabilidad de cierre

El documento incorpora en la oportunidad comercial:

* asesor responsable
* fecha probable
* probabilidad de cierre 

Mi versión no incluyó este dato.

### Debe existir en la oportunidad

Campos como:

* Valor estimado
* Probabilidad (%)
* Fecha estimada de cierre
* Prioridad
* Riesgo

---

# GAP 4. Seguimiento comercial más robusto

El PDF define que en cada seguimiento se registren:

* objeciones
* próxima acción
* fecha
* motivo de espera 

Yo resumí esta etapa.

### Recomiendo ampliar la ficha de seguimiento con:

* Objeción principal
* Competidor
* Motivo de espera
* Próximo contacto
* Fecha
* Responsable
* Estado emocional del cliente
* Probabilidad de compra

---

# GAP 5. Dashboard Comercial

Mi propuesta contempla indicadores generales, pero el documento es más específico. 

Conviene incluir:

## KPIs

* Ventas realizadas
* Ventas no concretadas
* Conversión
* Tiempo promedio de cierre
* Tiempo de primera respuesta
* Reservas por mes
* Reservas por año
* Ventas por asesor
* Cotizaciones enviadas
* Seguimientos pendientes

---

# GAP 6. Continuidad Operativa

Este es el punto más importante del documento.

Aunque lo desarrollé, el PDF deja claro que el CRM debe permitir que otra asesora retome un caso **sin pérdida de contexto**. 

Sugiero añadir una **Vista de Contexto Rápido** con:

### Resumen del caso

* Última interacción
* Próxima acción
* Estado del pipeline
* Última cotización
* Itinerario enviado
* Servicios especiales
* Documentos pendientes
* Responsable anterior
* Notas destacadas

Este componente no aparece explícitamente en mi propuesta.

---

# GAP 7. Casos Especiales

El PDF plantea una decisión funcional clave:

> ¿Existe procedimiento cargado o requiere escalamiento? 

Mi propuesta solo contempla consultar procedimientos.

Conviene añadir un flujo:

```
Consulta

↓

Existe procedimiento

↓

Sí
Mostrar respuesta

↓

No

↓

Crear caso pendiente

↓

Asignar especialista

↓

Actualizar Base de Conocimiento
```

Esto convierte al CRM en una base de conocimiento viva.

---

# GAP 8. Registro de motivos de pérdida

Aunque lo mencioné en el backlog, el documento le da un peso mayor como fuente de mejora continua. 

Conviene normalizar un catálogo de motivos:

* Precio
* Fecha
* Competencia
* No respondió
* Canceló viaje
* Documentación
* Cupos agotados
* Cambio de destino
* Otro (comentario)

---

# GAP 9. Pipeline Comercial

Mi pipeline está alineado, pero el documento propone etapas específicas:

* Lead
* Calificado
* Itinerario enviado
* Cotización enviada
* Seguimiento
* Reservado
* Vendido
* Perdido 

Para mantener consistencia, usaría exactamente esos nombres como estados oficiales del CRM.

---

# GAP 10. Quick Wins

El documento propone tres prioridades concretas. 

Los dos primeros están cubiertos, pero falta reforzar el tercero:

> Automatizar recordatorios de seguimiento y alertas de oportunidades inactivas.

Esto es especialmente relevante para evitar que las oportunidades se enfríen por falta de contacto.

---

# Conclusión
# Análisis Estratégico del CRM Comercial para Agencia de Viajes

A partir de la conversación, se observa que la dueña de la agencia no está solicitando únicamente un CRM para registrar clientes. En realidad, busca una **plataforma de inteligencia comercial y continuidad operativa**, donde cualquier asesora pueda vender con el mismo nivel de conocimiento que la persona más experimentada, incluso si esta no está disponible.

El CRM debe acompañar todo el **Customer Journey** del viajero:

**Inspiración → Consideración → Decisión → Reserva → Viaje → Fidelización**

---

# 1. Insights de negocio

## Pain Points detectados

| Problema                                                                  | Evidencia                                                                 |
| ------------------------------------------------------------------------- | ------------------------------------------------------------------------- |
| Dependencia del conocimiento de Karina                                    | "Karina no me contesta..."                                                |
| El conocimiento comercial está en las personas y no en el sistema         | Pepita no sabe responder sobre cuna, mascota o equipaje                   |
| Las asesoras pierden tiempo buscando información en páginas de aerolíneas | "No tiene que entrar a AeroEuropa a buscar..."                            |
| Los procedimientos no están documentados                                  | Se desea una base de procedimientos comerciales                           |
| No existe continuidad comercial                                           | Cuando falta la asesora principal, el proceso se detanca                  |
| El CRM actual no ayuda a vender                                           | Solo registra información, pero no guía la venta                          |
| Falta seguimiento estructurado                                            | Se mencionan ventas realizadas y no concretadas como necesidad de control |

---

## Deseos explícitos

* Enamorar primero al pasajero.
* No vender precio desde el inicio.
* Tener procedimientos comerciales cargados.
* Capacitar indirectamente al equipo mediante el CRM.
* Reducir dependencia de personas.
* Tener dashboard comercial.
* Tener seguimiento.
* Tener perfil del cliente.
* Programa de fidelización.
* Reservas centralizadas.
* Estadísticas comerciales.

---

## Deseos implícitos

* Convertir el CRM en la memoria institucional.
* Reducir errores de asesoras nuevas.
* Disminuir tiempos de respuesta.
* Uniformizar el discurso comercial.
* Incrementar la tasa de cierre.
* Mejorar la experiencia del cliente.

---

## Dependencias críticas

| Persona | Riesgo                      | Cómo lo resuelve el CRM        |
| ------- | --------------------------- | ------------------------------ |
| Karina  | Alto conocimiento operativo | Base de conocimiento comercial |
| Pepita  | Baja experiencia            | Procedimientos guiados         |
| Dueña   | Capacitación constante      | CRM como asistente comercial   |

---

# 2. Roles y Permisos

| Rol                              | Qué necesita ver                                                                      | Qué necesita hacer                                           | Nivel de acceso |
| -------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------------ | --------------- |
| Dueña / Administradora Comercial | Todo el negocio, dashboards, procedimientos, ventas, indicadores                      | Configurar procesos, aprobar cambios, gestionar usuarios     | Total           |
| Supervisora Comercial            | Pipeline completo, desempeño del equipo, cotizaciones, seguimientos                   | Supervisar ventas, reasignar leads, apoyar cierres           | Alto            |
| Asesora Comercial                | Leads asignados, itinerarios, cotizaciones, historial, procedimientos                 | Cotizar, vender, registrar actividades, realizar seguimiento | Operativo       |
| Backup Comercial                 | Historial completo del cliente, notas, itinerarios, procedimientos, tareas pendientes | Continuar ventas iniciadas por otra asesora                  | Operativo       |
| Operaciones / Reservas           | Reservas confirmadas, pasajeros, pagos, documentación                                 | Gestionar reservas y coordinación del viaje                  | Medio           |
| Marketing / Fidelización         | Base de clientes, historial de viajes, campañas, encuestas                            | Ejecutar campañas, programas de fidelización                 | Medio           |
| Cliente / Pasajero               | Estado de su reserva, documentos, itinerario                                          | Consultar información y completar registros                  | Restringido     |

---

# 3. Embudo Comercial (Pipeline CRM)

## Customer Journey

```
Inspiración
        │
Lead Nuevo
        │
Lead Calificado
        │
Itinerario Explicativo Enviado
(Enamorar)
        │
Seguimiento
        │
Cotización Enviada
        │
Negociación
        │
Reserva
        │
Pago Confirmado
        │
Venta Ganada
        │
Transferencia a Operaciones
        │
Pre Viaje
        │
Viaje
        │
Post Viaje
        │
Encuesta
        │
Programa de Fidelización
        │
Recompra
```

---

# 4. Flujo de Usuario End-to-End (User Flow)

## 1. Captación del Lead

**Acción:** Cliente llega desde web, WhatsApp, redes sociales, llamada o referido.

**Módulo CRM:** Leads.

**Dato capturado:**

* Nombre
* Teléfono
* Correo
* Destino de interés
* Fecha tentativa
* Canal de origen

**Decisión:**

¿Cliente nuevo?

* Sí → Crear ficha.
* No → Recuperar historial.

---

## 2. Descubrimiento

**Acción:** La asesora identifica necesidades.

**Módulo:**

Perfil del Cliente.

**Captura:**

* Tipo de viaje
* Presupuesto aproximado
* Número de pasajeros
* Niños
* Adultos mayores
* Mascotas
* Preferencias

---

## 3. Enamoramiento del destino

**Acción:**

La asesora envía un itinerario explicativo.

No habla primero de precio.

Habla de:

* Experiencias
* Actividades
* Fotos
* Lugares
* Beneficios

**Módulo:**

Itinerarios.

**Dato registrado:**

* Itinerario enviado
* Fecha
* Apertura
* Comentarios del cliente

**Decisión:**

¿El cliente muestra interés?

Sí

↓

Cotización.

No

↓

Seguimiento.

---

## 4. Cotización

**Acción**

La asesora prepara la propuesta económica.

**Módulo**

Cotizaciones.

Incluye:

* Precio
* Hoteles
* Vuelos
* Vigencia
* Condiciones

---

## 5. Procedimientos Especiales

Antes del cierre el CRM pregunta automáticamente:

¿Viaja con mascota?

¿Necesita cuna?

¿Necesita silla de ruedas?

¿Viaja con bebé?

¿Viaja con DNI?

¿Viaja con pasaporte?

¿Necesita visa?

¿Equipaje adicional?

Cada respuesta abre el procedimiento correspondiente.

---

## 6. Cierre

**Acción**

Reserva.

**Módulo**

Reservas.

Captura:

* Pago
* Estado
* Cupos
* Pasajeros
* Archivos

---

## 7. Transferencia a Operaciones

El expediente queda completo.

Operaciones recibe:

* Cliente
* Itinerario
* Pagos
* Procedimientos especiales
* Observaciones

---

## 8. Previaje

Checklist automático.

* Documentación
* Equipaje
* Seguros
* Check-in
* Recordatorios

---

## 9. Viaje

Seguimiento opcional.

---

## 10. Post Viaje

Encuesta.

Calificación.

Problemas.

Fotos.

Testimonios.

---

## 11. Fidelización

Campañas.

Cumpleaños.

Promociones.

Clientes frecuentes.

Programa de puntos.

---

# 5. Arquitectura de Módulos del CRM

| Módulo                     | Función                                                                                           |
| -------------------------- | ------------------------------------------------------------------------------------------------- |
| Leads                      | Registro y clasificación de prospectos                                                            |
| Perfil del Cliente         | Historial, preferencias, viajes y seguimiento                                                     |
| Itinerarios / Explicativos | Presentación emocional del destino sin priorizar el precio                                        |
| Cotizaciones               | Elaboración y envío de propuestas económicas                                                      |
| Pipeline Comercial         | Gestión visual de etapas comerciales                                                              |
| Reservas                   | Cupos, pagos, pasajeros, confirmaciones                                                           |
| Procedimientos Comerciales | Base de conocimiento: equipaje, documentación, mascotas, cunas, políticas por aerolínea y destino |
| Base de Conocimiento       | Manuales internos, preguntas frecuentes y guías de venta                                          |
| Dashboard Comercial        | Ventas realizadas, perdidas, conversión, reservas por período y desempeño por asesor              |
| Seguimiento Comercial      | Tareas, recordatorios y próximas acciones                                                         |
| Fidelización               | Encuestas, campañas, programas de beneficios y recompra                                           |
| Continuidad Operativa      | Historial completo, notas, traspaso entre asesoras y vista rápida para backups                    |
| Gobernanza y Auditoría     | Versionado de procedimientos, registro de cambios y control de accesos                            |

---

# 6. Backlog Comercial

| Tarea                                 | Responsable                 | Frecuencia               | Disparador                                          | Resultado esperado           |
| ------------------------------------- | --------------------------- | ------------------------ | --------------------------------------------------- | ---------------------------- |
| Registrar lead                        | Asesora                     | Inmediato                | Nuevo contacto                                      | Lead creado                  |
| Clasificar lead                       | Asesora                     | Inmediato                | Lead registrado                                     | Prioridad definida           |
| Enviar itinerario explicativo         | Asesora                     | Primer contacto          | Lead calificado                                     | Cliente motivado             |
| Generar cotización                    | Asesora                     | Bajo demanda             | Interés confirmado                                  | Propuesta enviada            |
| Programar seguimiento                 | Asesora                     | Después de cada contacto | Cotización enviada                                  | Próxima acción registrada    |
| Registrar motivo de venta perdida     | Asesora                     | Cuando aplique           | Venta perdida                                       | Información para análisis    |
| Confirmar venta                       | Asesora                     | Al recibir pago          | Pago confirmado                                     | Venta ganada                 |
| Transferir expediente a Operaciones   | Asesora                     | Tras la venta            | Venta ganada                                        | Expediente completo          |
| Gestionar reserva                     | Operaciones                 | Diario                   | Expediente recibido                                 | Reserva confirmada           |
| Ejecutar encuesta postviaje           | Marketing                   | Al finalizar el viaje    | Viaje completado                                    | Retroalimentación obtenida   |
| Ejecutar campaña de fidelización      | Marketing                   | Mensual                  | Clientes elegibles                                  | Incremento de recompra       |
| Actualizar procedimientos comerciales | Responsable de conocimiento | Trimestral               | Revisión programada o cambio de proveedor           | Base de conocimiento vigente |
| Capacitación interna sobre CRM        | Supervisora Comercial       | Mensual                  | Incorporación de personal o actualización relevante | Equipo alineado              |

---

# 7. Reglas de Actualización y Gobernanza

### Frecuencia de revisión

* Revisión obligatoria **cada tres meses**.
* Revisión extraordinaria cuando cambie una política de aerolínea, proveedor o destino.

### Responsables

| Tipo      | Responsable                               |
| --------- | ----------------------------------------- |
| Funcional | Dueña / Supervisora Comercial             |
| Operativo | Responsable de Procedimientos Comerciales |
| Ejecución | Equipo Comercial                          |

### Registro de cambios

Cada actualización debe registrar:

* Fecha
* Versión
* Responsable
* Motivo del cambio
* Procedimiento afectado
* Evidencia o fuente de la actualización

### Notificación al equipo

Cuando un procedimiento cambie:

* Generar una notificación interna en el CRM.
* Mostrar un resumen de cambios al iniciar sesión.
* Solicitar confirmación de lectura para procedimientos críticos.

### Gestión de nuevos casos

Si una asesora encuentra un escenario no documentado (por ejemplo, una nueva política para viajar con mascotas o un requisito documental inusual), deberá registrar un **"Caso Pendiente de Documentar"** con la descripción, evidencia y solución aplicada. Este caso ingresará a revisión y, una vez validado, se incorporará a la base de conocimiento con su versión correspondiente.

---

# Quick Wins Prioritarios

1. **Separar claramente "Itinerario" y "Cotización"** para reforzar una venta consultiva: primero se vende la experiencia, luego el precio.
2. **Crear un módulo de Procedimientos Comerciales** con búsqueda rápida por aerolínea, destino, proveedor y tipo de servicio (equipaje, documentación, mascotas, cunas, asistencia especial).
3. **Implementar una vista de "Continuidad Operativa"** que permita a cualquier asesora retomar un caso en menos de un minuto con el contexto completo.
4. **Estandarizar el pipeline comercial** con etapas obligatorias y criterios de avance, evitando oportunidades sin seguimiento.
5. **Incorporar indicadores comerciales** (ventas ganadas, perdidas, conversión, reservas por período y rendimiento por asesor) para facilitar la toma de decisiones.
6. **Establecer un ciclo formal de gobernanza del conocimiento**, garantizando que la información comercial permanezca actualizada y accesible para todo el equipo.


**Nivel de alineación global: 95%.**

No encontré contradicciones entre el documento y el análisis que elaboramos. Los ajustes identificados son principalmente de **mayor detalle funcional** y fortalecen el diseño del CRM.

## Recomendación

Antes de pasar a un PRD o al diseño de pantallas, incorporaría estos elementos adicionales:

1. Omnicanalidad completa.
2. Clasificación de oportunidades (FIT, grupo, corporativo, etc.).
3. Probabilidad de cierre y fecha estimada.
4. Seguimiento comercial enriquecido con objeciones y próximas acciones.
5. Dashboard con KPIs detallados.
6. Vista de contexto rápido para continuidad operativa.
7. Flujo de escalamiento cuando no exista un procedimiento documentado.
8. Catálogo estructurado de motivos de pérdida.
9. Pipeline con estados normalizados.
10. Alertas automáticas para oportunidades inactivas.

Con estas mejoras, el documento quedaría prácticamente al **100% de alineación** con el modelo funcional definido en el PDF y además estaría listo para transformarse en un PRD detallado, historias de usuario o especificaciones de desarrollo.

---

# Complementos al Diseño del CRM Comercial

## 1. Omnicanalidad 360° del Cliente

### Objetivo

Centralizar todas las interacciones del cliente en una única ficha para garantizar continuidad comercial y trazabilidad.

### Canales soportados

* Sitio Web
* Formularios
* WhatsApp
* Llamadas telefónicas
* Correo electrónico
* Facebook Messenger
* Instagram
* Referidos
* Atención presencial

### Información registrada

* Canal de origen
* Fecha y hora
* Responsable
* Mensaje enviado
* Respuesta recibida
* Archivos adjuntos
* Estado de lectura (cuando aplique)

---

## 2. Clasificación Comercial de Oportunidades

Cada oportunidad deberá clasificarse desde el inicio para adaptar el proceso comercial.

| Tipo          | Descripción          |
| ------------- | -------------------- |
| FIT           | Viajero individual   |
| Pareja        | Dos pasajeros        |
| Familiar      | Grupo familiar       |
| Grupo         | Viajes grupales      |
| Corporativo   | Empresas             |
| Escolar       | Colegios             |
| Incentivos    | Viajes empresariales |
| Personalizado | Viajes a medida      |

Campos adicionales:

* Valor estimado
* Número de pasajeros
* Temporada
* Destino
* Prioridad
* Nivel de urgencia

---

# 3. Scoring Comercial

Cada oportunidad tendrá un indicador de avance.

Campos

* Probabilidad de cierre (%)
* Fecha estimada de compra
* Valor esperado
* Riesgo
* Prioridad

Ejemplo

```text
Destino: Europa

Valor: USD 15,000

Probabilidad: 80%

Estado: Cotización enviada

Próximo seguimiento:
15/09/2026
```

---

# 4. Seguimiento Comercial Enriquecido

Este módulo será el centro operativo del CRM.

## Registro de cada interacción

* Fecha
* Hora
* Asesora
* Medio utilizado
* Resumen
* Objeciones
* Estado emocional del cliente
* Próxima acción
* Fecha del próximo contacto
* Responsable

## Tipos de actividad

* Llamada
* WhatsApp
* Correo
* Reunión
* Videollamada
* Nota interna
* Seguimiento automático

## Objeciones

* Precio
* Tiempo
* Visa
* Documentación
* No responde
* Comparando opciones
* Espera vacaciones
* Otro

---

# 5. Módulo de Comunicaciones (Integración Externa)

Este módulo amplía el CRM con capacidades de comunicación omnicanal mediante integraciones con servicios especializados.

## Funciones

* Envío de WhatsApp
* Envío de correos electrónicos
* Plantillas comerciales
* Recordatorios automáticos
* Confirmaciones
* Campañas
* Seguimientos automáticos

## Integraciones previstas

### WhatsApp

* Twilio
* Meta WhatsApp Business API
* Proveedores compatibles

Funciones:

* Envío manual
* Envío automático
* Confirmación de lectura
* Historial de conversación
* Adjuntos
* Plantillas aprobadas

---

### Email

Integraciones posibles:

* Mailchimp
* SendGrid
* Amazon SES
* SMTP corporativo
* Brevo (Sendinblue)

Funciones

* Cotizaciones
* Itinerarios
* Confirmaciones
* Recordatorios
* Encuestas
* Campañas
* Fidelización

---

## Automatizaciones

Ejemplos

Cuando:

Cotización enviada

↓

Esperar 48 horas

↓

No responde

↓

Enviar WhatsApp automático

↓

Esperar 72 horas

↓

Enviar correo

↓

Crear tarea para asesora

---

Otro ejemplo

Reserva confirmada

↓

Enviar correo

↓

Enviar WhatsApp

↓

Enviar checklist

↓

Programar recordatorio

↓

Encuesta post viaje

---

## Historial Unificado

Todas las comunicaciones quedarán registradas.

Ejemplo

```text
20/05

WhatsApp enviado

Leído

✔

21/05

Correo enviado

Abierto

✔

22/05

Cliente respondió

✔

23/05

Llamada realizada

✔
```

---

# 6. Dashboard Comercial Avanzado

## KPIs

### Ventas

* Ventas realizadas
* Ventas perdidas
* Conversión
* Ticket promedio
* Margen

### Leads

* Nuevos
* Calificados
* En seguimiento
* Sin contacto
* Inactivos

### Actividad

* Llamadas
* Correos
* WhatsApp enviados
* Seguimientos pendientes

### Rendimiento

* Ventas por asesora
* Conversión por asesora
* Tiempo promedio de respuesta
* Tiempo promedio de cierre

### Fidelización

* Clientes recurrentes
* Encuestas
* NPS
* Recompra

---

# 7. Vista de Continuidad Operativa (Modo Backup)

Cuando una asesora no esté disponible, otra podrá retomar el caso desde una vista consolidada.

## Resumen del Cliente

* Nombre
* Estado del pipeline
* Responsable anterior
* Última actividad
* Próxima acción
* Fecha del viaje
* Valor de la venta
* Nivel de prioridad

---

## Información Comercial

* Itinerario enviado
* Cotización enviada
* Última versión
* Comentarios
* Objeciones

---

## Información Operativa

* Pasajeros
* Documentación
* Mascotas
* Cunas
* Equipaje
* Servicios especiales

---

## Procedimientos asociados

Accesos rápidos a:

* Aerolínea
* Destino
* Equipaje
* Documentación
* Proveedor

---

# 8. Gestión Inteligente del Conocimiento

Cuando el CRM no encuentre un procedimiento.

Flujo

```text
Buscar procedimiento

↓

Existe

↓

Sí

↓

Mostrar

↓

No

↓

Crear Caso

↓

Asignar especialista

↓

Validar

↓

Publicar procedimiento

↓

Notificar al equipo
```

Cada procedimiento tendrá:

* Versión
* Responsable
* Fecha
* Estado
* Historial

---

# 9. Catálogo de Motivos de Pérdida

Será obligatorio registrar el motivo.

Catálogo

* Precio
* Competencia
* No respondió
* Canceló viaje
* Cambio de fecha
* Documentación
* Visa
* Cupos agotados
* Problemas económicos
* Cambio de destino
* Otro

Esto permitirá construir reportes para mejorar el discurso comercial, ajustar la oferta y optimizar el seguimiento.

---

# 10. Pipeline Comercial Oficial

El CRM utilizará una única nomenclatura para evitar interpretaciones distintas entre asesoras.

| Estado                    | Objetivo                       |
| ------------------------- | ------------------------------ |
| Lead Nuevo                | Prospecto registrado           |
| Lead Contactado           | Primer contacto realizado      |
| Lead Calificado           | Necesidad validada             |
| Itinerario Enviado        | Cliente en fase de inspiración |
| Seguimiento               | Cliente evaluando              |
| Cotización Enviada        | Propuesta económica presentada |
| Negociación               | Resolución de objeciones       |
| Reserva Provisional       | Cupos apartados                |
| Pago Pendiente            | Esperando confirmación         |
| Venta Ganada              | Venta cerrada                  |
| Venta Perdida             | Oportunidad descartada         |
| Transferido a Operaciones | Entrega del expediente         |
| Previaje                  | Preparación del viaje          |
| Viaje en Curso            | Seguimiento operativo          |
| Postviaje                 | Encuesta y cierre              |
| Fidelización              | Campañas y recompra            |

---

# 11. Automatización de Oportunidades Inactivas

El CRM deberá monitorear oportunidades sin actividad y ejecutar acciones automáticas.

## Reglas sugeridas

| Días sin actividad | Acción                                                            |
| ------------------ | ----------------------------------------------------------------- |
| 2 días             | Recordatorio a la asesora                                         |
| 5 días             | Envío automático de WhatsApp (si aplica)                          |
| 7 días             | Envío automático de correo electrónico                            |
| 10 días            | Escalamiento a supervisora                                        |
| 15 días            | Clasificar como "En Riesgo"                                       |
| 30 días            | Cerrar como "Venta Perdida" o "Dormida", según política comercial |

---

# Resultado Final

Con estos complementos, el documento deja de ser un análisis descriptivo y se convierte en una **especificación funcional integral** para un CRM comercial especializado en agencias de viajes. La solución queda estructurada alrededor de cuatro pilares:

1. **Gestión Comercial End-to-End**, con un pipeline alineado al customer journey del viajero.
2. **Continuidad Operativa**, asegurando que cualquier asesora pueda retomar una oportunidad con contexto completo y procedimientos documentados.
3. **Base de Conocimiento Viva**, con gobernanza, versionado y actualización continua de procedimientos comerciales.
4. **Comunicación Omnicanal Integrada**, incorporando un módulo de mensajería y correo mediante integraciones con plataformas como **Twilio**, **Meta WhatsApp Business API**, **Mailchimp**, **SendGrid**, **Amazon SES**, **Brevo** u otros proveedores equivalentes, manteniendo un historial unificado de todas las interacciones.

Con esta versión ya se dispone de una base suficientemente completa para iniciar el diseño UX/UI, elaborar el PRD detallado, definir historias de usuario, criterios de aceptación y planificar el desarrollo del CRM.


==========================================================

# PRODUCT REQUIREMENTS DOCUMENT (PRD)

**Proyecto:** CRM Comercial para Agencia de Viajes y Turismo

**Versión:** 1.0

**Estado:** Draft

**Autor:** Indrox Requirements Architect

---

# 1. Resumen Ejecutivo

## Nombre del producto

CRM Comercial Inteligente para Agencias de Viajes

---

## Visión

Construir una plataforma CRM especializada para agencias de viajes que permita gestionar integralmente el ciclo comercial del cliente, desde la captación del lead hasta la fidelización, reduciendo la dependencia del conocimiento individual de los asesores mediante procedimientos comerciales estandarizados, automatización y una base de conocimiento viva.

---

## Problema

Actualmente el conocimiento comercial reside en personas específicas.

Cuando una asesora experimentada no está disponible:

* se pierde tiempo
* disminuye la calidad del servicio
* aumenta el riesgo de errores
* disminuye la conversión

Además:

* no existe continuidad comercial
* los procedimientos están dispersos
* las asesoras buscan información manualmente
* no existe trazabilidad del proceso comercial

---

## Oportunidad

Crear un CRM especializado en turismo que sea simultáneamente:

* CRM Comercial
* Base de Conocimiento
* Plataforma de Seguimiento
* Motor de Automatización
* Dashboard Gerencial
* Plataforma de Fidelización

---

# 2. Objetivos del Producto

## Objetivo General

Incrementar la productividad comercial y la continuidad operativa mediante un CRM especializado en turismo.

---

## Objetivos específicos

### O1

Reducir la dependencia del conocimiento de personas.

---

### O2

Incrementar la conversión Lead → Venta.

---

### O3

Reducir tiempos de respuesta.

---

### O4

Centralizar la información comercial.

---

### O5

Automatizar tareas repetitivas.

---

### O6

Crear una base viva de conocimiento.

---

### O7

Mejorar la experiencia del pasajero.

---

# 3. KPIs

## Comerciales

* Leads nuevos
* Leads calificados
* Tasa de conversión
* Ticket promedio
* Ventas por asesor
* Ventas ganadas
* Ventas perdidas
* Motivos de pérdida
* Tiempo promedio de cierre

---

## Operativos

* Tiempo de primera respuesta
* Seguimientos vencidos
* Procedimientos consultados
* Procedimientos actualizados
* Casos escalados
* Casos resueltos

---

## Fidelización

* NPS
* Recompra
* Clientes recurrentes
* Encuestas respondidas

---

# 4. Alcance

## Incluye

CRM Comercial

Pipeline

Leads

Clientes

Itinerarios

Cotizaciones

Reservas

Seguimiento

Operaciones

Dashboard

Reportes

Base de Conocimiento

Procedimientos

Fidelización

Automatizaciones

WhatsApp

Correo

Auditoría

Roles

Permisos

---

## Fuera de alcance (MVP)

Facturación electrónica

Contabilidad

RRHH

Nómina

ERP financiero

---

# 5. Stakeholders

| Stakeholder           | Interés |
| --------------------- | ------- |
| Dueña                 | Alto    |
| Supervisora Comercial | Alto    |
| Asesoras              | Alto    |
| Operaciones           | Alto    |
| Marketing             | Medio   |
| Clientes              | Alto    |
| Dirección             | Alto    |

---

# 6. Personas

## Persona 1

Karina

Asesora Senior

Problema:

Todo depende de ella.

Objetivo:

Delegar sin perder calidad.

---

## Persona 2

Pepita

Asesora Junior

Problema:

No conoce todos los procedimientos.

Objetivo:

Responder correctamente sin depender de otra persona.

---

## Persona 3

Cliente

Desea

* rapidez
* confianza
* claridad
* seguimiento

---

# 7. Customer Journey

```text
Inspiración

↓

Descubrimiento

↓

Comparación

↓

Cotización

↓

Negociación

↓

Reserva

↓

Pago

↓

Pre Viaje

↓

Viaje

↓

Post Viaje

↓

Fidelización
```

---

# 8. Problemas Detectados

## Comerciales

No existe separación entre

* Inspiración
* Cotización

---

## Operativos

No existe continuidad.

---

## Información

Los procedimientos están dispersos.

---

## Tecnología

No existe historial unificado.

---

# 9. Propuesta de Valor

El CRM permitirá:

✔ vender mejor

✔ responder más rápido

✔ capacitar automáticamente

✔ mantener continuidad

✔ automatizar seguimientos

✔ mejorar conversión

---

# 10. Arquitectura Funcional

## Módulos

### CRM Comercial

### Leads

### Clientes

### Pipeline

### Itinerarios

### Cotizaciones

### Reservas

### Operaciones

### Dashboard

### Reportes

### Procedimientos Comerciales

### Base de Conocimiento

### Automatizaciones

### Comunicaciones

### Marketing

### Fidelización

### Configuración

### Seguridad

### Auditoría

---

# 11. Pipeline Comercial

```text
Lead Nuevo

↓

Lead Contactado

↓

Lead Calificado

↓

Itinerario Enviado

↓

Seguimiento

↓

Cotización Enviada

↓

Negociación

↓

Reserva

↓

Pago

↓

Venta Ganada

↓

Operaciones

↓

Pre Viaje

↓

Viaje

↓

Post Viaje

↓

Fidelización
```

---

# 12. Integraciones

## WhatsApp

Funciones

* envío
* recepción
* plantillas
* recordatorios

---

## Email

Funciones

* cotizaciones
* campañas
* confirmaciones

---

## Integraciones previstas

* Twilio
* Meta WhatsApp API
* Mailchimp
* SendGrid
* Amazon SES
* Brevo
* SMTP

---

# 13. Automatizaciones

Cuando

Lead nuevo

↓

Crear tarea

↓

Asignar asesor

↓

Primer contacto

---

Cotización enviada

↓

48 horas

↓

No responde

↓

WhatsApp

↓

Correo

↓

Nueva tarea

---

Venta ganada

↓

Transferir

↓

Operaciones

↓

Checklist

↓

Encuesta

---

# 14. Requerimientos Funcionales (Resumen)

### RF-001

Registrar Leads.

---

### RF-002

Gestionar Pipeline.

---

### RF-003

Crear Itinerarios.

---

### RF-004

Generar Cotizaciones.

---

### RF-005

Gestionar Reservas.

---

### RF-006

Gestionar Clientes.

---

### RF-007

Seguimiento Comercial.

---

### RF-008

Enviar WhatsApp.

---

### RF-009

Enviar Correos.

---

### RF-010

Automatizaciones.

---

### RF-011

Dashboard Comercial.

---

### RF-012

Base de Conocimiento.

---

### RF-013

Procedimientos Comerciales.

---

### RF-014

Continuidad Operativa.

---

### RF-015

Fidelización.

---

### RF-016

Auditoría.

---

### RF-017

Gestión de Usuarios.

---

### RF-018

Roles y Permisos.

---

# 15. Requerimientos No Funcionales

Disponibilidad

99.9%

---

Tiempo de respuesta

< 2 segundos

---

Seguridad

RBAC

MFA

HTTPS

Cifrado

---

Escalabilidad

10.000 clientes

100 usuarios simultáneos

---

Auditoría

100% de cambios registrados

---

# 16. Riesgos

| Riesgo                                | Mitigación                                |
| ------------------------------------- | ----------------------------------------- |
| Baja adopción                         | Capacitación y onboarding                 |
| Datos incompletos                     | Campos obligatorios y validaciones        |
| Procedimientos desactualizados        | Gobernanza trimestral                     |
| Dependencia de integraciones externas | Arquitectura desacoplada y reintentos     |
| Resistencia al cambio                 | Gestión del cambio y métricas de adopción |

---

# 17. MVP (Versión 1.0)

Se recomienda incluir:

* Gestión de Leads.
* Pipeline Comercial.
* Perfil de Cliente 360°.
* Itinerarios.
* Cotizaciones.
* Reservas.
* Seguimiento Comercial.
* Base de Conocimiento.
* Procedimientos Comerciales.
* Dashboard Comercial.
* Integración con WhatsApp.
* Integración con Correo Electrónico.
* Automatizaciones básicas.
* Roles y Permisos.
* Auditoría.

Se dejan para versiones posteriores capacidades avanzadas como campañas de marketing complejas, analítica predictiva e integraciones profundas con proveedores turísticos.

---

# 18. Roadmap Propuesto

| Versión         | Alcance                                                                                                                                        |
| --------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| **MVP 1.0**     | CRM Comercial, Pipeline, Leads, Clientes, Itinerarios, Cotizaciones, Reservas, Seguimiento, Base de Conocimiento, WhatsApp, Correo y Dashboard |
| **Versión 1.5** | Automatizaciones avanzadas, Marketing, Fidelización y Reportes ejecutivos                                                                      |
| **Versión 2.0** | Integraciones con proveedores turísticos, pasarelas de pago, firma electrónica, IA para recomendaciones y analítica avanzada                   |

---



==================================

**plantilla estándar** para el resto del FRS

==================================

Me parece el siguiente paso correcto. Sin embargo, aquí hay una consideración importante desde la perspectiva de Ingeniería de Requerimientos.

## Recomendación de arquitectura documental

Un **FRS (Functional Requirements Specification)** no debería organizarse únicamente por requerimientos, sino **por módulos funcionales**. Es la forma en que trabajan equipos de producto y desarrollo en empresas SaaS, ya que facilita la implementación, el diseño UX/UI y la trazabilidad.

Dado el alcance de este CRM, estimo aproximadamente:

* **18 módulos**
* **85–120 pantallas**
* **250–350 requerimientos funcionales**
* **200–300 historias de usuario**
* **500+ criterios Given/When/Then**

Por ello, propongo estructurar el FRS en un documento maestro y un capítulo por módulo.

# Estructura del FRS

```text
FRS-000 Introducción

FRS-001 Dashboard

FRS-002 Gestión de Leads

FRS-003 Perfil del Cliente

FRS-004 Pipeline Comercial

FRS-005 Itinerarios

FRS-006 Cotizaciones

FRS-007 Reservas

FRS-008 Operaciones

FRS-009 Procedimientos Comerciales

FRS-010 Base de Conocimiento

FRS-011 Seguimiento Comercial

FRS-012 Comunicaciones
          WhatsApp
          Email
          Automatizaciones

FRS-013 Marketing

FRS-014 Fidelización

FRS-015 Reportes

FRS-016 Configuración

FRS-017 Seguridad

FRS-018 Auditoría
```

---

# Cada módulo tendrá exactamente la misma estructura

Por ejemplo:

```
FRS-002

Gestión de Leads

1 Objetivo

2 Actores

3 Flujo UX

4 Pantallas

5 Componentes UI

6 Campos

7 Acciones

8 Reglas

9 Validaciones

10 Estados

11 Automatizaciones

12 APIs

13 Integraciones

14 Historias de Usuario

15 Criterios Given/When/Then

16 Casos borde

17 Métricas

18 Permisos
```

Esta estructura garantiza consistencia y trazabilidad.

---

# Empezaremos con el módulo más importante

## FRS-002 – Gestión de Leads

---

# FRS-002 Gestión de Leads

## 1. Objetivo

Administrar el ciclo de vida completo de un prospecto desde su ingreso por cualquier canal hasta su conversión en oportunidad comercial, asegurando trazabilidad, asignación, seguimiento y continuidad operativa.

---

## 2. Objetivos del módulo

* Centralizar todos los leads.
* Eliminar duplicados.
* Registrar origen.
* Asignar asesor.
* Priorizar oportunidades.
* Medir conversión.
* Integrar comunicaciones.
* Preparar el paso al Pipeline Comercial.

---

## 3. Actores

| Rol         | Participación  |
| ----------- | -------------- |
| Dueña       | Administración |
| Supervisora | Supervisión    |
| Asesora     | Operación      |
| Backup      | Continuidad    |
| Marketing   | Captación      |

---

# 4. User Flow

```
Nuevo Lead

↓

Validación

↓

¿Existe?

↓

SI

Fusionar

↓

NO

Crear Lead

↓

Asignar asesor

↓

Primer contacto

↓

Calificación

↓

Crear oportunidad

↓

Pipeline
```

---

# 5. UX/UI

## Pantalla 1

### Lista de Leads

Componentes

* Tabla
* Buscador
* Filtros
* KPIs
* Botón Nuevo Lead
* Importar
* Exportar

---

### KPIs

* Leads nuevos
* Leads activos
* Leads perdidos
* Conversión
* Tiempo de respuesta

---

## Tabla

Columnas

Nombre

Destino

Origen

Estado

Asesor

Probabilidad

Fecha

Próxima actividad

---

## Acciones

Ver

Editar

Eliminar

Asignar

Fusionar

Convertir

Enviar WhatsApp

Enviar Correo

Crear tarea

---

# Pantalla 2

Detalle del Lead

---

## Sección Información General

Campos

Nombre

Apellido

Documento

Email

Teléfono

WhatsApp

Ciudad

País

Idioma

Fecha nacimiento

---

## Preferencias

Destino

Fecha viaje

Presupuesto

Cantidad pasajeros

Adultos

Niños

Mascotas

Necesita cuna

Movilidad reducida

Tipo viaje

Canal origen

---

## Historial

Timeline

* llamadas
* WhatsApp
* correo
* notas
* tareas

---

## Archivos

* Pasaporte
* DNI
* Cotizaciones
* Fotos

---

## Actividades

* Nueva llamada
* WhatsApp
* Correo
* Nota
* Tarea
* Reunión

---

# 6. Componentes UX

Card Lead

Card Actividad

Timeline

Pipeline

Sidebar

Tabs

Modal Crear Lead

Modal Seguimiento

Drawer Historial

---

# 7. Campos

## Lead

| Campo        | Tipo     | Obligatorio |
| ------------ | -------- | ----------- |
| Nombre       | Texto    | Sí          |
| Email        | Email    | No          |
| Teléfono     | Texto    | Sí          |
| WhatsApp     | Texto    | No          |
| Destino      | Catálogo | Sí          |
| Fecha Viaje  | Fecha    | No          |
| Presupuesto  | Moneda   | No          |
| Estado       | Catálogo | Sí          |
| Asesor       | Usuario  | Sí          |
| Prioridad    | Catálogo | Sí          |
| Probabilidad | %        | No          |

---

# 8. Estados

Nuevo

Contactado

Calificado

En seguimiento

Convertido

Perdido

Archivado

---

# 9. Acciones

Crear

Editar

Eliminar

Duplicar

Fusionar

Asignar

Reasignar

Exportar

Importar

Convertir

Enviar WhatsApp

Enviar Correo

Crear Cotización

Crear Itinerario

Crear Reserva

---

# 10. Reglas de Negocio

### RN-001

No puede existir un lead sin asesor asignado.

---

### RN-002

Todo lead nuevo debe tener una tarea inicial de contacto.

---

### RN-003

No se puede convertir un lead sin haber sido calificado.

---

### RN-004

Antes de crear una cotización, debe existir un itinerario enviado o una justificación registrada para omitir esa etapa.

---

### RN-005

Si se detecta un lead con el mismo correo o teléfono, el sistema deberá advertir al usuario y permitir fusionar registros para mantener un historial único.

---

### RN-006

Todo cambio de estado debe registrar usuario, fecha, hora y motivo.

---

# 11. Validaciones

* Nombre obligatorio.
* Teléfono o correo obligatorio.
* Destino obligatorio.
* No permitir duplicados.
* Validar formato de correo.
* Validar formato de teléfono.
* La fecha de viaje no puede ser anterior a la fecha actual.
* La probabilidad de cierre debe estar entre 0 y 100.

---

# 12. Automatizaciones

## Lead nuevo

↓

Asignar asesor por reglas de negocio (territorio, carga de trabajo o especialidad).

↓

Crear tarea "Primer contacto".

↓

Enviar notificación al asesor.

↓

Iniciar temporizador de SLA.

---

## Sin contacto en 2 horas (configurable)

↓

Notificar al asesor.

↓

Escalar a supervisora si supera el SLA definido.

---

## Cotización enviada

↓

Esperar 48 horas.

↓

Si no hay respuesta:

* Enviar WhatsApp (integración externa).
* Registrar actividad.
* Crear tarea de seguimiento.

---

## Oportunidad inactiva

↓

Recordatorio.

↓

Correo.

↓

Escalamiento.

---

# 13. APIs e Integraciones

## APIs internas

* Crear Lead.
* Actualizar Lead.
* Consultar Lead.
* Convertir Lead.
* Fusionar Leads.
* Obtener historial.
* Obtener actividades.

## Integraciones externas

**WhatsApp Business API** (Twilio, Meta u otros)

* Envío de mensajes.
* Plantillas aprobadas.
* Confirmación de entrega y lectura.
* Adjuntos.

**Correo electrónico**

* Mailchimp.
* SendGrid.
* Amazon SES.
* Brevo.
* SMTP corporativo.

**Sitio Web**

* Formularios de contacto.
* Landing pages.

**Redes Sociales**

* Captura de leads desde campañas (según integración disponible).

---

# 14. Historias de Usuario

### HU-LEAD-001

**Como** asesora comercial,

**quiero** registrar un nuevo lead desde cualquier canal,

**para** iniciar el proceso comercial sin perder información.

**Criterios de aceptación**

**Given** que el usuario tiene permisos de creación,

**When** completa los campos obligatorios y guarda el formulario,

**Then** el sistema crea el lead, asigna un identificador único, registra el canal de origen y crea la tarea de primer contacto.

---

### HU-LEAD-002

**Como** supervisora,

**quiero** reasignar un lead a otra asesora,

**para** garantizar continuidad operativa cuando la responsable no esté disponible.

**Criterios de aceptación**

**Given** un lead activo,

**When** la supervisora cambia la asesora responsable,

**Then** el sistema conserva el historial, notifica a la nueva responsable y registra el cambio en la auditoría.

---

### HU-LEAD-003

**Como** asesora,

**quiero** enviar un mensaje de WhatsApp desde la ficha del lead,

**para** mantener toda la conversación centralizada en el CRM.

**Criterios de aceptación**

**Given** que el lead tiene un número de WhatsApp válido y la integración está configurada,

**When** selecciono una plantilla y envío el mensaje,

**Then** el sistema registra el contenido, el estado de envío y la respuesta (si la plataforma la devuelve) en el historial del cliente.

---

# 15. Permisos

| Acción                  | Dueña | Supervisora |     Asesora    |      Backup     | Marketing |
| ----------------------- | :---: | :---------: | :------------: | :-------------: | :-------: |
| Ver leads               |   ✔   |      ✔      |  ✔ (asignados) | ✔ (reasignados) |     ✔     |
| Crear lead              |   ✔   |      ✔      |        ✔       |        ✔        |     ✔     |
| Editar lead             |   ✔   |      ✔      |  ✔ (asignados) | ✔ (reasignados) |     ✖     |
| Eliminar lead           |   ✔   |      ✔      |        ✖       |        ✖        |     ✖     |
| Reasignar lead          |   ✔   |      ✔      |        ✖       |        ✖        |     ✖     |
| Convertir a oportunidad |   ✔   |      ✔      |        ✔       |        ✔        |     ✖     |
| Enviar WhatsApp         |   ✔   |      ✔      |        ✔       |        ✔        |     ✖     |
| Enviar correo           |   ✔   |      ✔      |        ✔       |        ✔        |     ✔     |
| Exportar leads          |   ✔   |      ✔      | Según permisos |        ✖        |     ✔     |

---

Perfecto. A partir de este punto comenzaremos a documentar el CRM como si fuera una **Functional Requirements Specification (FRS)** de nivel Enterprise. Mantendremos una estructura uniforme para todos los módulos, facilitando la implementación, el diseño UX/UI y la planificación ágil.

Dado que el módulo de **Leads** ya está definido, el siguiente módulo debe ser el núcleo del CRM:

> **FRS-003 – Pipeline Comercial y Gestión de Oportunidades**

Este módulo es el "motor" del CRM. Todo lo que ocurre después de captar un lead (itinerario, cotización, seguimiento, negociación, reserva y cierre) sucede aquí.

---

# FRS-003 – Pipeline Comercial y Gestión de Oportunidades

**Código:** FRS-003

**Versión:** 1.0

**Prioridad:** Crítica

**Dependencias:** FRS-002 Gestión de Leads

---

# 1. Objetivo

Administrar el ciclo comercial completo de cada oportunidad de negocio, permitiendo visualizar el estado de cada cliente dentro del embudo de ventas, registrar todas las actividades comerciales, automatizar seguimientos y garantizar la continuidad operativa.

---

# 2. Objetivos del Módulo

* Visualizar todas las oportunidades.
* Gestionar el pipeline comercial.
* Registrar el avance de cada venta.
* Controlar seguimientos.
* Medir probabilidades de cierre.
* Automatizar tareas comerciales.
* Transferir oportunidades a Operaciones.
* Facilitar que otra asesora continúe una venta sin pérdida de contexto.

---

# 3. Actores

| Rol                   | Participación               |
| --------------------- | --------------------------- |
| Dueña                 | Administración total        |
| Supervisora Comercial | Supervisión y reasignación  |
| Asesora Comercial     | Gestión de oportunidades    |
| Backup Comercial      | Continuidad operativa       |
| Operaciones           | Recepción de ventas ganadas |
| Marketing             | Consulta para campañas      |

---

# 4. Flujo UX del Módulo

```text
Lead Calificado
      │
      ▼
Crear Oportunidad
      │
      ▼
Enviar Itinerario
      │
      ▼
Seguimiento Inicial
      │
      ▼
¿Cliente interesado?
 ├── No → Venta Perdida
 └── Sí
       │
       ▼
Enviar Cotización
       │
       ▼
Negociación
       │
       ▼
¿Acepta propuesta?
 ├── No → Seguimiento / Venta Perdida
 └── Sí
       │
       ▼
Reserva
       │
       ▼
Pago
       │
       ▼
Venta Ganada
       │
       ▼
Transferir a Operaciones
```

---

# 5. UX/UI

## Pantalla 1 – Pipeline Comercial (Vista Kanban)

### Objetivo

Visualizar todas las oportunidades por etapa.

### Columnas

* Lead Nuevo
* Contactado
* Calificado
* Itinerario Enviado
* Seguimiento
* Cotización Enviada
* Negociación
* Reserva
* Pago Pendiente
* Venta Ganada
* Venta Perdida

Cada tarjeta mostrará:

* Nombre del cliente
* Destino
* Fecha estimada de viaje
* Valor estimado
* Probabilidad de cierre
* Asesor responsable
* Próxima actividad
* Días sin movimiento
* Indicador de prioridad (Alta, Media, Baja)

### Acciones

* Arrastrar entre etapas (Drag & Drop).
* Abrir ficha.
* Crear tarea.
* Registrar llamada.
* Enviar WhatsApp.
* Enviar correo.
* Agregar nota.
* Crear cotización.
* Convertir a reserva.

---

## Pantalla 2 – Detalle de la Oportunidad

### Información General

* Código de oportunidad.
* Cliente.
* Tipo de viaje.
* Destino.
* Fecha tentativa.
* Cantidad de pasajeros.
* Valor estimado.
* Probabilidad de cierre.
* Estado actual.
* Asesor responsable.

### Timeline Comercial

* Llamadas.
* WhatsApp.
* Correos.
* Reuniones.
* Cotizaciones.
* Itinerarios.
* Notas internas.
* Cambios de estado.

### Panel de Actividades

* Llamar.
* Programar seguimiento.
* Enviar itinerario.
* Enviar cotización.
* Registrar objeción.
* Cambiar estado.
* Transferir.

---

# 6. Componentes UX

* Vista Kanban.
* Vista Lista.
* Filtros dinámicos.
* Timeline.
* Panel lateral de actividades.
* Indicadores de SLA.
* Alertas visuales.
* Buscador global.

---

# 7. Modelo de Datos

## Oportunidad

| Campo                    | Tipo            | Obligatorio |
| ------------------------ | --------------- | ----------- |
| ID                       | UUID            | Sí          |
| Cliente                  | Relación        | Sí          |
| Lead origen              | Relación        | Sí          |
| Estado                   | Catálogo        | Sí          |
| Destino                  | Catálogo        | Sí          |
| Tipo de viaje            | Catálogo        | Sí          |
| Pasajeros                | Número          | Sí          |
| Valor estimado           | Moneda          | Sí          |
| Probabilidad             | %               | Sí          |
| Fecha estimada de cierre | Fecha           | Sí          |
| Prioridad                | Alta/Media/Baja | Sí          |
| Asesor                   | Usuario         | Sí          |
| Supervisor               | Usuario         | No          |
| Próxima actividad        | Fecha/Hora      | Sí          |
| Motivo de pérdida        | Catálogo        | No          |

---

# 8. Estados del Flujo

| Estado             | Descripción                    |
| ------------------ | ------------------------------ |
| Nuevo              | Oportunidad creada             |
| Contactado         | Primer contacto realizado      |
| Calificado         | Cliente con potencial          |
| Itinerario Enviado | Fase de inspiración            |
| Seguimiento        | Esperando respuesta            |
| Cotización Enviada | Propuesta económica presentada |
| Negociación        | Resolviendo objeciones         |
| Reserva            | Cupo bloqueado                 |
| Pago Pendiente     | Esperando confirmación         |
| Venta Ganada       | Cierre exitoso                 |
| Venta Perdida      | Oportunidad descartada         |
| Transferido        | Entregado a Operaciones        |

---

# 9. Acciones Disponibles

* Crear oportunidad.
* Editar.
* Cambiar etapa.
* Reasignar asesor.
* Registrar llamada.
* Registrar reunión.
* Enviar WhatsApp.
* Enviar correo.
* Crear itinerario.
* Crear cotización.
* Crear reserva.
* Cerrar venta.
* Marcar venta perdida.
* Transferir a Operaciones.

---

# 10. Reglas de Negocio

### RN-101

Una oportunidad solo puede crearse a partir de un lead calificado.

### RN-102

Toda oportunidad debe tener un asesor responsable.

### RN-103

No se puede enviar una cotización sin haber registrado previamente un itinerario o una excepción autorizada.

### RN-104

Toda venta perdida debe registrar un motivo obligatorio.

### RN-105

Una oportunidad en estado "Pago Pendiente" no puede transferirse a Operaciones.

### RN-106

Cuando una oportunidad cambie a "Venta Ganada", el sistema debe crear automáticamente el expediente para Operaciones.

### RN-107

Si una oportunidad permanece más de 7 días sin actividad, deberá generar una alerta visible y una tarea automática.

### RN-108

Solo Supervisora o Dueña pueden retroceder una oportunidad a una etapa anterior.

---

# 11. Validaciones

* Probabilidad entre 0% y 100%.
* Fecha de cierre mayor o igual a la fecha actual.
* No permitir dos oportunidades activas para el mismo viaje y cliente sin justificación.
* El valor estimado debe ser mayor que cero.
* La fecha de próxima actividad es obligatoria antes de cerrar una interacción.

---

# 12. Automatizaciones

### Automatización 1 – Primer Seguimiento

**Disparador:** Cambio a "Itinerario Enviado".

**Acción:**

* Crear tarea de seguimiento para 48 horas.
* Enviar recordatorio a la asesora.

---

### Automatización 2 – Cliente Inactivo

**Disparador:** 5 días sin actividad.

**Acción:**

* Crear alerta.
* Notificar a la supervisora.
* Programar contacto.

---

### Automatización 3 – Venta Ganada

**Acción:**

* Crear expediente de reserva.
* Transferir a Operaciones.
* Enviar correo de confirmación.
* Enviar WhatsApp de bienvenida.
* Crear checklist de documentación.

---

### Automatización 4 – Venta Perdida

**Acción:**

* Solicitar motivo obligatorio.
* Programar campaña de recuperación a 90 días (si aplica).

---

# 13. APIs e Integraciones

## APIs Internas

* Crear oportunidad.
* Actualizar oportunidad.
* Cambiar estado.
* Consultar pipeline.
* Obtener historial.
* Transferir a Operaciones.

## Integraciones

### WhatsApp

* Enviar mensajes desde la oportunidad.
* Registrar conversación.
* Estado de entrega.

### Correo Electrónico

* Enviar itinerarios.
* Enviar cotizaciones.
* Confirmaciones.
* Seguimientos.

### Calendario

* Sincronización de actividades.
* Recordatorios.

### Motor de Automatización

* Ejecución de reglas por eventos.
* SLA.
* Escalamientos.

---

# 14. Historias de Usuario

## HU-PIPE-001

**Como** asesora comercial,

**quiero** mover una oportunidad entre las etapas del pipeline,

**para** reflejar el avance real de la negociación.

**Criterios de aceptación**

**Given** una oportunidad activa,

**When** la asesora cambia la etapa,

**Then** el sistema registra el cambio, actualiza el historial y ejecuta las automatizaciones asociadas.

---

## HU-PIPE-002

**Como** supervisora,

**quiero** visualizar todas las oportunidades en un tablero Kanban,

**para** identificar cuellos de botella y redistribuir la carga de trabajo.

**Criterios de aceptación**

**Given** que existen oportunidades activas,

**When** accedo al Pipeline Comercial,

**Then** el sistema muestra las oportunidades agrupadas por etapa, con filtros por asesor, destino, prioridad y fecha.

---

## HU-PIPE-003

**Como** backup comercial,

**quiero** acceder al contexto completo de una oportunidad,

**para** continuar la atención sin depender de la asesora original.

**Criterios de aceptación**

**Given** una oportunidad asignada al equipo,

**When** abro el detalle de la oportunidad,

**Then** puedo consultar el historial, las comunicaciones, las cotizaciones, los itinerarios, las notas, las objeciones y la próxima acción pendiente.

---

## HU-PIPE-004

**Como** asesora comercial,

**quiero** enviar un itinerario y una cotización desde la oportunidad,

**para** mantener toda la documentación asociada al mismo expediente.

**Criterios de aceptación**

**Given** una oportunidad en estado "Calificado",

**When** genero y envío un itinerario o una cotización,

**Then** el documento queda versionado, registrado en el historial y disponible para futuras consultas.

---

# 15. Matriz de Permisos

| Acción                   | Dueña | Supervisora |    Asesora    |      Backup     |  Operaciones  |
| ------------------------ | :---: | :---------: | :-----------: | :-------------: | :-----------: |
| Ver Pipeline             |   ✔   |      ✔      | ✔ (asignadas) | ✔ (autorizadas) |    Consulta   |
| Crear oportunidad        |   ✔   |      ✔      |       ✔       |        ✔        |       ✖       |
| Cambiar etapa            |   ✔   |      ✔      |       ✔       |        ✔        |       ✖       |
| Reasignar oportunidad    |   ✔   |      ✔      |       ✖       |        ✖        |       ✖       |
| Cerrar venta             |   ✔   |      ✔      |       ✔       |        ✔        |       ✖       |
| Marcar venta perdida     |   ✔   |      ✔      |       ✔       |        ✔        |       ✖       |
| Transferir a Operaciones |   ✔   |      ✔      |       ✔       |        ✔        | ✔ (recepción) |
| Editar valor estimado    |   ✔   |      ✔      |       ✔       |        ✔        |       ✖       |
| Consultar historial      |   ✔   |      ✔      |       ✔       |        ✔        |       ✔       |

---

Excelente. A partir de este punto entramos al **núcleo del CRM**.

Si observas CRMs como Salesforce, Dynamics, HubSpot o Zoho, **todo gira alrededor del Cliente**.

Por eso, después de **Leads** y **Pipeline**, el siguiente módulo no es Cotizaciones, sino el **Perfil del Cliente 360°**, porque será consumido por prácticamente todos los módulos del sistema.

---

# FRS-004 – Perfil del Cliente 360°

**Código:** FRS-004

**Nombre:** Perfil del Cliente 360°

**Prioridad:** Crítica

**Versión:** 1.0

**Dependencias**

* FRS-002 Gestión de Leads
* FRS-003 Pipeline Comercial

---

# 1. Objetivo

Consolidar en una única ficha toda la información relevante del cliente, permitiendo que cualquier colaborador autorizado conozca el contexto completo de la relación comercial, los viajes realizados, las preferencias, las comunicaciones, los documentos, las reservas y las oportunidades activas, garantizando continuidad operativa y una atención personalizada.

---

# 2. Objetivos del Módulo

* Mantener una única ficha por cliente.
* Evitar registros duplicados.
* Centralizar información comercial y operativa.
* Facilitar la continuidad entre asesoras.
* Personalizar futuras ofertas.
* Conservar el historial completo.
* Servir como base para marketing y fidelización.

---

# 3. Actores

| Rol                     | Participación                      |
| ----------------------- | ---------------------------------- |
| Dueña                   | Administración                     |
| Supervisora Comercial   | Supervisión                        |
| Asesora Comercial       | Gestión diaria                     |
| Backup Comercial        | Continuidad                        |
| Operaciones             | Consulta y actualización operativa |
| Marketing               | Segmentación y campañas            |
| Atención al Cliente     | Consulta                           |
| Cliente (Portal futuro) | Consulta parcial (fase posterior)  |

---

# 4. User Flow

```text
Lead convertido

↓

Crear Cliente

↓

Completar Perfil

↓

Registrar Preferencias

↓

Registrar Viajeros

↓

Registrar Documentación

↓

Historial Comercial

↓

Reservas

↓

Viajes

↓

Postventa

↓

Fidelización

↓

Nuevas oportunidades
```

---

# 5. UX/UI

## Pantalla 1 – Directorio de Clientes

### Objetivo

Visualizar todos los clientes registrados.

### Componentes

* Buscador global.
* Filtros avanzados.
* Tabla.
* Vista tipo tarjeta.
* Segmentos guardados.
* Exportación.
* Importación.

### Filtros

* Destino favorito.
* País.
* Asesor.
* Estado.
* Cliente nuevo.
* Cliente recurrente.
* Último viaje.
* Próximo viaje.
* Programa de fidelización.
* Tipo de cliente.
* Cumpleaños.
* Nacionalidad.

---

## Tabla

Columnas

* Código Cliente.
* Nombre.
* Documento.
* Teléfono.
* Correo.
* Ciudad.
* País.
* Último viaje.
* Próximo viaje.
* Valor acumulado.
* Estado.
* Asesor.

---

## Acciones

* Ver ficha.
* Editar.
* Fusionar.
* Crear oportunidad.
* Crear cotización.
* Crear reserva.
* Enviar WhatsApp.
* Enviar correo.
* Registrar actividad.

---

# Pantalla 2 – Perfil 360°

La pantalla estará organizada en pestañas.

---

## Pestaña 1 – Resumen

Información rápida.

* Foto.
* Nombre.
* Nivel de cliente.
* Estado.
* Ejecutivo.
* Valor total comprado.
* Próximo viaje.
* Última actividad.
* Próxima actividad.

Indicadores

* Número de viajes.
* Conversión.
* Compras.
* Cancelaciones.
* Valor histórico.

---

## Pestaña 2 – Información Personal

Campos

| Campo            | Tipo     | Obligatorio |
| ---------------- | -------- | ----------- |
| Nombre           | Texto    | Sí          |
| Apellidos        | Texto    | Sí          |
| Documento        | Catálogo | Sí          |
| Número documento | Texto    | Sí          |
| Fecha nacimiento | Fecha    | No          |
| Sexo             | Catálogo | No          |
| Nacionalidad     | Catálogo | Sí          |
| Estado civil     | Catálogo | No          |
| Profesión        | Texto    | No          |

---

## Datos de Contacto

* Celular
* WhatsApp
* Email principal
* Email alterno
* Dirección
* Ciudad
* País

---

## Contacto de Emergencia

* Nombre
* Parentesco
* Teléfono
* Email

---

# Pestaña 3 – Preferencias de Viaje

Este apartado es clave para la personalización de la experiencia y futuras campañas.

### Destinos favoritos

### Tipo de viaje

* Playa
* Aventura
* Cultural
* Familiar
* Corporativo
* Lujo
* Mochilero
* Religioso
* Cruceros

### Presupuesto habitual

### Aerolíneas preferidas

### Hoteles preferidos

### Tipo de habitación

### Idioma

### Forma de pago preferida

### Frecuencia de viaje

### Fechas favoritas

### Restricciones alimentarias

### Necesidades especiales

* Movilidad reducida.
* Cuna.
* Mascota.
* Equipamiento médico.
* Asistencia especial.

---

# Pestaña 4 – Familia y Viajeros Frecuentes

No todos los pasajeros son clientes diferentes.

Debe permitir registrar:

* Cónyuge.
* Hijos.
* Padres.
* Amigos frecuentes.
* Empresa.

Cada viajero tendrá:

* Documento.
* Fecha nacimiento.
* Pasaporte.
* Restricciones.
* Relación.

Esto permitirá generar reservas familiares sin volver a digitar información.

---

# Pestaña 5 – Historial Comercial

Timeline cronológico.

Eventos

* Lead creado.
* Llamada.
* WhatsApp.
* Email.
* Itinerario.
* Cotización.
* Negociación.
* Venta.
* Pago.
* Reserva.
* Cancelación.
* Encuesta.

Cada evento tendrá:

* Fecha.
* Usuario.
* Resultado.
* Comentarios.

---

# Pestaña 6 – Reservas

Listado completo.

Estado

* Confirmada.
* Pendiente.
* Cancelada.
* Finalizada.

Acciones

* Ver reserva.
* Descargar voucher.
* Consultar pagos.

---

# Pestaña 7 – Documentos

Documentos personales

* DNI.
* Pasaporte.
* Visa.
* Carné de vacunación.
* Seguro.
* Consentimientos.

Cada documento tendrá:

* Fecha emisión.
* Fecha vencimiento.
* País.
* Estado.

El sistema notificará documentos próximos a vencer.

---

# Pestaña 8 – Comunicaciones

Historial unificado.

WhatsApp.

Correos.

Llamadas.

SMS.

Notas.

Campañas.

Estado

* Enviado.
* Entregado.
* Leído.
* Respondido.

---

# Pestaña 9 – Fidelización

Programa.

Puntos.

Beneficios.

Nivel.

Viajes.

Referidos.

Encuestas.

NPS.

Recompra.

---

# 6. Componentes UX

* Perfil lateral.
* Timeline.
* Tabs.
* Indicadores KPI.
* Tarjetas.
* Panel de actividad.
* Document Viewer.
* Chat Viewer.
* Timeline interactivo.
* Upload Manager.

---

# 7. Modelo de Datos

## Cliente

| Campo              | Tipo     |
| ------------------ | -------- |
| ClienteID          | UUID     |
| Código             | Texto    |
| Estado             | Catálogo |
| Ejecutivo          | Usuario  |
| Segmento           | Catálogo |
| Nivel Fidelización | Catálogo |
| Valor Histórico    | Decimal  |
| Fecha Alta         | Fecha    |

---

## Relación Familiar

Cliente

↓

Tiene

↓

Muchos Viajeros

---

## Cliente

↓

Tiene

↓

Muchas Reservas

---

## Cliente

↓

Tiene

↓

Muchas Oportunidades

---

## Cliente

↓

Tiene

↓

Muchas Comunicaciones

---

## Cliente

↓

Tiene

↓

Muchos Documentos

---

# 8. Acciones

Crear.

Editar.

Fusionar.

Desactivar.

Exportar.

Crear oportunidad.

Crear cotización.

Crear reserva.

Enviar WhatsApp.

Enviar correo.

Subir documento.

Registrar nota.

Registrar llamada.

Agregar familiar.

Agregar viajero.

Consultar historial.

---

# 9. Reglas de Negocio

### RN-201

No puede existir más de un cliente con el mismo documento de identidad.

---

### RN-202

Si un lead coincide con un cliente existente, deberá asociarse al perfil en lugar de crear un nuevo registro.

---

### RN-203

Toda interacción comercial deberá quedar registrada automáticamente en el historial del cliente.

---

### RN-204

Los documentos con fecha de vencimiento deberán generar alertas configurables antes de expirar.

---

### RN-205

El historial comercial no podrá eliminarse; solo se permitirán correcciones mediante registros auditados.

---

### RN-206

Las preferencias de viaje deberán poder actualizarse sin perder el histórico de cambios.

---

### RN-207

Los viajeros frecuentes podrán reutilizarse en nuevas reservas sin volver a capturar sus datos.

---

# 10. Validaciones

* Documento único.
* Correo válido.
* Teléfono válido.
* Fecha de nacimiento lógica.
* Pasaporte con fecha de vencimiento posterior a la fecha actual (cuando se registre uno nuevo).
* Documentos obligatorios según el tipo de viaje configurado.

---

# 11. Automatizaciones

## Cliente nuevo

↓

Asignar ejecutivo.

↓

Crear ficha.

↓

Sincronizar historial del lead.

---

## Cumpleaños

↓

Enviar correo.

↓

Enviar WhatsApp.

↓

Crear tarea para asesora.

---

## Documento próximo a vencer

↓

90 días antes.

↓

Enviar recordatorio.

↓

Crear alerta.

---

## Cliente sin comprar durante 12 meses

↓

Ingresar automáticamente a campaña de recuperación.

---

## Cliente VIP

↓

Notificar promociones exclusivas.

↓

Asignar prioridad alta en futuras oportunidades.

---

# 12. APIs e Integraciones

## APIs

* Crear cliente.
* Actualizar cliente.
* Consultar perfil.
* Obtener historial.
* Adjuntar documentos.
* Consultar reservas.
* Consultar oportunidades.

## Integraciones

**WhatsApp Business API**

* Historial.
* Mensajes.
* Plantillas.

**Correo**

* Envíos.
* Aperturas.
* Rebotes.

**Motor documental**

* Almacenamiento seguro.
* Versionado.

**Motor de campañas**

* Segmentación.
* Automatización.

---

# 13. Historias de Usuario

### HU-CLI-001

**Como** asesora comercial,

**quiero** consultar el perfil completo del cliente,

**para** comprender su historial antes de atenderlo.

**Criterios de aceptación**

**Given** un cliente existente,

**When** abro su ficha,

**Then** el sistema muestra su información personal, historial, oportunidades, reservas, comunicaciones, documentos y preferencias en una única vista.

---

### HU-CLI-002

**Como** backup comercial,

**quiero** acceder a las notas y decisiones tomadas por otra asesora,

**para** continuar la negociación sin pedir nuevamente información al cliente.

**Criterios de aceptación**

**Given** un cliente con una oportunidad activa,

**When** consulto el timeline,

**Then** visualizo todas las interacciones ordenadas cronológicamente con usuario, fecha y resultado.

---

### HU-CLI-003

**Como** responsable de marketing,

**quiero** segmentar clientes por preferencias y comportamiento,

**para** ejecutar campañas personalizadas.

**Criterios de aceptación**

**Given** clientes con preferencias registradas,

**When** aplico filtros por destino, frecuencia de viaje o nivel de fidelización,

**Then** el sistema genera un segmento reutilizable para campañas.

---

# 14. Matriz de Permisos

| Acción                  | Dueña | Supervisora |     Asesora    |     Backup     |   Operaciones  |     Marketing    |
| ----------------------- | :---: | :---------: | :------------: | :------------: | :------------: | :--------------: |
| Ver perfil              |   ✔   |      ✔      |        ✔       |        ✔       |        ✔       | ✔ (segmentación) |
| Editar datos personales |   ✔   |      ✔      |        ✔       | ✔ (autorizado) | ✔ (operativos) |         ✖        |
| Fusionar clientes       |   ✔   |      ✔      |        ✖       |        ✖       |        ✖       |         ✖        |
| Subir documentos        |   ✔   |      ✔      |        ✔       |        ✔       |        ✔       |         ✖        |
| Consultar historial     |   ✔   |      ✔      |        ✔       |        ✔       |        ✔       |         ✖        |
| Registrar actividades   |   ✔   |      ✔      |        ✔       |        ✔       |        ✔       |         ✖        |
| Exportar datos          |   ✔   |      ✔      | Según política |        ✖       |        ✖       |   ✔ (segmentos)  |

---

# Dependencias con otros módulos

El **Perfil del Cliente 360°** actúa como el núcleo de información compartida del CRM. Se integra con:

* **FRS-002 – Gestión de Leads**: conversión de prospectos en clientes.
* **FRS-003 – Pipeline Comercial**: consulta y actualización del contexto durante la venta.
* **FRS-005 – Itinerarios**: personalización según preferencias del cliente.
* **FRS-006 – Cotizaciones**: reutilización de datos y viajeros frecuentes.
* **FRS-007 – Reservas**: creación de expedientes y gestión de pasajeros.
* **FRS-009 – Procedimientos Comerciales**: registro de requisitos especiales (mascotas, cunas, equipaje, documentación).
* **FRS-011 – Seguimiento Comercial** y **FRS-012 – Comunicaciones**: consolidación del historial de interacciones.
* **FRS-014 – Fidelización**: cálculo de beneficios, campañas y recompra.

---

## Recomendación de arquitectura

Antes de abordar **Cotizaciones** o **Reservas**, el siguiente módulo recomendado es **FRS-005 – Itinerarios (Módulo de Inspiración Comercial)**. Este módulo es un diferenciador del negocio: separa explícitamente la fase de **"enamorar con el itinerario"** de la **cotización económica**, tal como se identificó en la conversación con la dueña de la agencia. Será la base para estandarizar la metodología comercial y aumentar la conversión antes de presentar precios.


Excelente. Este módulo es probablemente el **factor diferenciador más importante del CRM**, porque refleja exactamente la metodología comercial descrita por la dueña de la agencia:

> **"Primero enamoro con el destino, después vendo el precio."**

Este enfoque rompe con el paradigma tradicional de los CRM, donde la cotización suele ser el primer documento generado. En este CRM, el **Itinerario Comercial** se convierte en un activo de venta independiente, diseñado para generar deseo y aumentar la conversión antes de presentar la propuesta económica.

---

# FRS-005 – Módulo de Itinerarios (Inspiración Comercial)

**Código:** FRS-005

**Nombre:** Gestión de Itinerarios Comerciales

**Versión:** 1.0

**Prioridad:** Crítica

**Dependencias**

* FRS-003 – Pipeline Comercial
* FRS-004 – Perfil del Cliente
* FRS-009 – Procedimientos Comerciales (para reglas específicas por destino)
* FRS-012 – Comunicaciones (envío por WhatsApp y correo)

---

# 1. Objetivo

Permitir a las asesoras construir, personalizar, enviar y dar seguimiento a itinerarios comerciales enfocados en inspirar al cliente y comunicar el valor de la experiencia de viaje, sin que el precio sea el elemento principal de la conversación.

El itinerario debe actuar como una herramienta comercial que incremente el interés del cliente y facilite la transición hacia la etapa de cotización.

---

# 2. Objetivos del Módulo

* Separar claramente la fase de inspiración de la fase de cotización.
* Estandarizar la metodología comercial de la agencia.
* Generar itinerarios reutilizables y personalizables.
* Incrementar la tasa de conversión.
* Reducir el tiempo de preparación de propuestas.
* Registrar el historial de versiones enviadas.
* Medir el impacto de los itinerarios en el cierre de ventas.

---

# 3. Actores

| Rol                   | Participación                             |
| --------------------- | ----------------------------------------- |
| Dueña                 | Administración y aprobación de plantillas |
| Supervisora Comercial | Revisión y publicación                    |
| Asesora Comercial     | Creación, personalización y envío         |
| Backup Comercial      | Consulta y reutilización                  |
| Marketing             | Diseño de contenidos e imágenes           |
| Cliente               | Recepción del itinerario                  |

---

# 4. Flujo UX

```text
Lead Calificado
        │
        ▼
Seleccionar Destino
        │
        ▼
Elegir Plantilla
        │
        ▼
Personalizar Itinerario
        │
        ▼
Vista Previa
        │
        ▼
Enviar
(WhatsApp / Correo / PDF)
        │
        ▼
Cliente revisa
        │
        ▼
¿Solicita cambios?
 ├── Sí → Editar versión
 └── No
        │
        ▼
Programar seguimiento
        │
        ▼
Crear Cotización
```

---

# 5. UX/UI

## Pantalla 1 – Biblioteca de Itinerarios

### Objetivo

Consultar todos los itinerarios disponibles.

### Componentes

* Buscador
* Categorías
* Destinos
* Filtros
* Vista Grid
* Vista Lista

### Filtros

* País
* Ciudad
* Tipo de viaje
* Temporada
* Duración
* Nivel de presupuesto
* Familiar
* Parejas
* Corporativo
* Aventura
* Lujo

---

## Acciones

* Crear
* Editar
* Duplicar
* Archivar
* Publicar
* Versionar
* Vista previa
* Compartir
* Enviar

---

# Pantalla 2 – Editor de Itinerarios

Editor visual basado en bloques.

## Componentes

### Encabezado

* Nombre del viaje
* Destino
* Duración
* Imagen principal
* Video promocional (opcional)
* Estado

---

## Bloques reutilizables

* Introducción emocional
* ¿Por qué visitar este destino?
* Itinerario día por día
* Actividades destacadas
* Galería de imágenes
* Recomendaciones
* Gastronomía
* Clima
* Cultura
* Lugares imperdibles
* Consejos
* Preguntas frecuentes
* Requisitos generales
* Testimonios
* Mapa
* Hoteles sugeridos
* Botón "Solicitar Cotización"

---

# Regla importante

El precio **no debe mostrarse** en este módulo.

Toda referencia económica será gestionada exclusivamente por el módulo de Cotizaciones (FRS-006).

---

# Pantalla 3 – Vista Previa

Versiones

* Desktop
* Tablet
* Mobile
* PDF
* WhatsApp
* Email

---

# Pantalla 4 – Historial

Registro de:

* Fecha
* Usuario
* Cliente
* Canal
* Versión
* Apertura
* Reenvíos

---

# 6. Componentes UX

* Editor drag & drop.
* Gestor multimedia.
* Biblioteca de bloques.
* Versionador.
* Vista previa responsiva.
* Panel de personalización.
* Selector de plantillas.
* Historial de envíos.

---

# 7. Modelo de Datos

## Itinerario

| Campo          | Tipo     | Obligatorio |
| -------------- | -------- | ----------- |
| ID             | UUID     | Sí          |
| Nombre         | Texto    | Sí          |
| Destino        | Catálogo | Sí          |
| Duración       | Número   | Sí          |
| Tipo de viaje  | Catálogo | Sí          |
| Estado         | Catálogo | Sí          |
| Plantilla      | Relación | Sí          |
| Responsable    | Usuario  | Sí          |
| Fecha creación | Fecha    | Sí          |
| Última versión | Número   | Sí          |

---

## Bloques

Cada itinerario estará compuesto por bloques reutilizables.

Tipos

* Texto
* Imagen
* Video
* Mapa
* Galería
* FAQ
* Botón
* Lista
* Timeline
* Recomendación

---

# 8. Acciones

* Crear itinerario.
* Duplicar.
* Versionar.
* Publicar.
* Archivar.
* Compartir.
* Descargar PDF.
* Enviar WhatsApp.
* Enviar correo.
* Asociar a oportunidad.
* Programar seguimiento.

---

# 9. Reglas de Negocio

### RN-301

Todo itinerario debe estar asociado a un destino.

### RN-302

No se podrá publicar un itinerario sin imagen principal.

### RN-303

El itinerario no podrá contener precios ni promociones económicas.

### RN-304

Cada modificación generará una nueva versión.

### RN-305

Los itinerarios publicados no podrán eliminarse; solo archivarse.

### RN-306

Todo envío deberá quedar asociado a una oportunidad comercial.

### RN-307

El sistema deberá registrar cuándo se envió, por qué canal y qué versión recibió el cliente.

### RN-308

Cada itinerario deberá estar clasificado por tipo de viaje para facilitar su reutilización.

---

# 10. Validaciones

* Nombre obligatorio.
* Destino obligatorio.
* Duración mayor a cero.
* Imagen principal obligatoria.
* Al menos un bloque de contenido.
* Validar enlaces multimedia.
* Validar formato PDF antes del envío.

---

# 11. Automatizaciones

## Automatización 1 – Envío

**Disparador**

Enviar itinerario.

**Acciones**

* Registrar actividad.
* Guardar versión.
* Registrar canal.
* Programar seguimiento en 48 horas.

---

## Automatización 2 – Apertura

Si la plataforma de comunicación devuelve métricas:

* Registrar apertura.
* Registrar clics.
* Registrar fecha de lectura.

---

## Automatización 3 – Seguimiento

48 horas después del envío:

* Crear tarea.
* Notificar a la asesora.
* Sugerir plantilla de WhatsApp.

---

## Automatización 4 – Conversión

Cuando el cliente solicite precios:

* Cambiar estado de la oportunidad a **"Listo para Cotización"**.
* Crear el expediente para el módulo de Cotizaciones (FRS-006).

---

# 12. APIs e Integraciones

## APIs internas

* Crear itinerario.
* Actualizar itinerario.
* Obtener itinerario.
* Versionar itinerario.
* Asociar a oportunidad.
* Registrar envío.

## Integraciones

### WhatsApp Business

* Compartir itinerario.
* Adjuntar PDF.
* Enlace web.
* Registrar entrega y lectura.

### Correo Electrónico

* Enviar HTML.
* Adjuntar PDF.
* Registrar apertura.
* Registrar clics.

### Gestor Multimedia

* Imágenes.
* Videos.
* Documentos.
* Mapas.

---

# 13. Historias de Usuario

## HU-ITI-001

**Como** asesora comercial,

**quiero** crear un itinerario basado en una plantilla,

**para** reducir el tiempo de preparación y mantener una comunicación homogénea.

### Criterios de aceptación

**Given** que existe una plantilla publicada,

**When** selecciono un destino y personalizo el contenido,

**Then** el sistema genera una nueva versión del itinerario asociada a la oportunidad.

---

## HU-ITI-002

**Como** asesora comercial,

**quiero** enviar el itinerario por WhatsApp o correo,

**para** inspirar al cliente antes de presentar la cotización.

### Criterios de aceptación

**Given** un itinerario publicado,

**When** selecciono el canal de envío,

**Then** el sistema registra la fecha, el canal, la versión enviada y programa un seguimiento automático.

---

## HU-ITI-003

**Como** supervisora comercial,

**quiero** controlar las versiones de los itinerarios,

**para** asegurar que el equipo utilice únicamente contenido vigente.

### Criterios de aceptación

**Given** que un itinerario tiene varias versiones,

**When** consulto el historial,

**Then** el sistema muestra la versión activa, las anteriores, el responsable de cada cambio y la fecha de publicación.

---

## HU-ITI-004

**Como** backup comercial,

**quiero** reutilizar un itinerario previamente enviado a un cliente similar,

**para** responder rápidamente sin empezar desde cero.

### Criterios de aceptación

**Given** un itinerario existente con permisos de reutilización,

**When** lo duplico para una nueva oportunidad,

**Then** el sistema crea una copia editable sin modificar el original y conserva la trazabilidad.

---

# 14. Permisos

| Acción               | Dueña | Supervisora |   Asesora   |      Backup     |   Marketing   |
| -------------------- | :---: | :---------: | :---------: | :-------------: | :-----------: |
| Ver itinerarios      |   ✔   |      ✔      |      ✔      |        ✔        |       ✔       |
| Crear                |   ✔   |      ✔      |      ✔      |        ✔        |       ✖       |
| Editar               |   ✔   |      ✔      | ✔ (propios) | ✔ (autorizados) | ✔ (contenido) |
| Publicar             |   ✔   |      ✔      |      ✖      |        ✖        |       ✖       |
| Versionar            |   ✔   |      ✔      |      ✔      |        ✔        |       ✔       |
| Archivar             |   ✔   |      ✔      |      ✖      |        ✖        |       ✖       |
| Enviar               |   ✔   |      ✔      |      ✔      |        ✔        |       ✖       |
| Gestionar plantillas |   ✔   |      ✔      |      ✖      |        ✖        |       ✔       |

---

# 15. Diseño UX recomendado

Este módulo debe transmitir la misma emoción que el producto turístico. Por ello, se recomienda un editor visual tipo "constructor de historias", donde la asesora pueda ensamblar experiencias mediante bloques de contenido reutilizables. Cada bloque debe incorporar una **biblioteca multimedia centralizada** (fotografías, videos, mapas, testimonios, actividades y recomendaciones), evitando duplicar contenido y garantizando consistencia entre asesoras.

Además, el módulo debe ofrecer una **vista comparativa** entre el itinerario enviado y la posterior cotización, reforzando la metodología comercial definida por la agencia:

> **Inspirar primero → Cotizar después → Cerrar la venta.**

Esta separación funcional convierte al itinerario en un diferenciador estratégico del CRM, alineado con el proceso comercial descrito por la dueña de la agencia y preparado para integrarse de forma natural con el siguiente módulo: **FRS-006 – Gestión de Cotizaciones**, donde se incorporarán precios, condiciones comerciales, vigencias, descuentos, pagos y aprobación de propuestas.


=====

***

## FRS-006 – Gestión de Cotizaciones

**Nombre:** Gestión de Cotizaciones  
**Objetivo:** Permitir que la asesora comercial genere, gestione y envíe cotizaciones formales a partir de un itinerario, manteniendo trazabilidad de montos, condiciones, vigencia y estado de la oportunidad.

**Alcance funcional:**
- Crear cotización asociada a:
  - Cliente/lead.
  - Oportunidad en pipeline.
  - Itinerario base seleccionado.
- Definir:
  - Paquete (destino, duración, hotel(es), transporte, tours, seguros).
  - Monto total y desglose (por pasajero, impuestos, cargos adicionales).
  - Vigencia de la cotización.
  - Condiciones comerciales (políticas de cambios, cancelaciones, pago).
- Enviar la cotización al cliente por:
  - Email.
  - WhatsApp (mediante integración).
- Registrar eventos:
  - Fecha de creación.
  - Fecha de envío.
  - Canal de envío.
  - Apertura (si aplica).
  - Comentarios del cliente.
- Estados de cotización:
  - Borrador.
  - Enviada.
  - Aceptada.
  - Rechazada.
  - Vencida.
- Permitir duplicar una cotización para variantes de oferta (ej. hotel superior, cambio de aerolínea).
- Asociar cotización aceptada con:
  - Reserva.
  - Venta ganada.

**Reglas clave:**
- No se puede crear reserva sin cotización aceptada, salvo casos manuales autorizados por Admin.
- Toda cotización debe estar vinculada a una oportunidad en el pipeline comercial.
- El sistema debe impedir modificar cotizaciones en estado “Aceptada” o “Vencida”; solo permitir crear versiones nuevas.

***

## FRS-007 – Pipeline Comercial de Oportunidades

**Nombre:** Gestión de Pipeline Comercial  
**Objetivo:** Estandarizar y controlar las etapas comerciales desde lead hasta venta ganada/perdida, con criterios claros de avance y métricas de conversión.

**Alcance funcional:**
- Definir estados oficiales del pipeline:
  - Lead nuevo.
  - Lead calificado.
  - Itinerario enviado.
  - Cotización enviada.
  - Seguimiento.
  - Reservado.
  - Venta ganada.
  - Venta perdida. [ppl-ai-file-upload.s3.amazonaws](https://ppl-ai-file-upload.s3.amazonaws.com/web/direct-files/attachments/4839024/c44a6b77-17f2-4578-82e8-418229e7a672/requerimientos-funcionales.md?AWSAccessKeyId=ASIA2F3EMEYE6WKI6YNO&Signature=NqAaBVAcfCkCVVZzjWd3DRYLE08%3D&x-amz-security-token=IQoJb3JpZ2luX2VjEEQaCXVzLWVhc3QtMSJGMEQCIGl%2F%2FjrVflqR1OF8T2PIzYNsoOKr%2FNhQ0J5IcICmoMwHAiAA7ljlm5KEcrsOwa1p2TEyEHWbvEIC9AVm1cjK0M7oUCrzBAgNEAEaDDY5OTc1MzMwOTcwNSIMFBkRLnfgiv2VK0FZKtAEnKL%2BeDPNFX4%2B6idlxViTRwiWfk3yQRnt10jzlftUQbNX6MIJMXbUdjMnr89nmKNssQ5R9evsc55d0JxflbjV0DKq4bN4hTkktoKjJk0W66ZooKUGkV2afXj9uBgTPvaU31670Fv6UQ6MGYgpL91vsLOOAFG0%2BLZsfzv1QVSUm%2F5W7qXiwQUF0aONfyZDpUeIuoXhwWAc2MgqR2yh%2BFW1u%2Bml3mrgYFgmmyW9K5Ne%2B6%2FXcrwYmBBlj3vVrxer2DjlNbC0PFRbgjxgW3q3Q2o%2BNEfAnAU0p2nFDvLC9vuZHxzDeXGOuMKsUsQFAYbgnwGhhlQhXEs%2FtU0a3nvu3fjxLjaR7Avbyqy6fn9CILq0zvhoviszhN3VDN0l71T7%2BCd%2FWwUurVhGK3tuY88CeMfLdJ9DzVUw9sBcfDmHL7RFZsW66VWj4bWNndW78UlvivDoKJPEDyPTdOZwr%2B7CI8Khi%2FhWzhLGxBckrgMWM9ZfP%2Fzsvot5wd3fHxV4FXpRTwIEKZpTUjuTkdSdZ4D3so6ljzhT5ifaMJSs43x3LniGxNinCmkgcL3D9U%2F6EGptmgQpQYVjOcsRdRb2dwVttE1L8nJk%2BVpADg96w%2FynCqEAoMjQZNKAPlme5zNmk7dsbMowf5WE2nMqwVlXduvpLsJ6lw2VMZGuskwZlTRGzf%2BD7n5DEuOFXFJD%2Ba1B4A%2BO%2FhFHkXvFFT2aj6M1pGzzfu4Ik41hqMXjeUurmUWOGU3FvVhldhi6EZ1O6lI4tnK879UNbHtclmtN2KDGKCOyENX51jD%2FpcfTBjqZAfVOea7pgNko8loNLOK4D9jVDNh0zw406P6rFZZ6vHth%2BK0ZNkbaE%2BXYNPi3vcn9dsPxNUGeFf9X8286HVXOgNfu8cZL4v28xv0D%2BmoP19WQ4xzEEW%2BSZdBmP6WqK%2FMMSzc7eKP2kpNDCLR%2FHqZBRhfe0UuGivHcC2deF9egKQhRz0xgoQ3%2FoUPEE0uD8ADmr%2BtQF%2B2tZuZQIA%3D%3D&Expires=1785848018)
- Registrar para cada oportunidad:
  - Valor estimado.
  - Probabilidad de cierre (%).
  - Fecha estimada de cierre.
  - Asesor responsable.
  - Tipo de oportunidad (FIT, pareja, familiar, grupo, corporativo, escolar, incentivos).
- Permitir mover oportunidades de etapa:
  - Manual, con registro de quién hizo el cambio y cuándo.
  - Automático (ej. al crear reserva se mueve a “Reservado”, al registrar pago a “Venta ganada”).
- Registrar motivo de pérdida en “Venta perdida” usando catálogo normalizado (precio, fecha, competencia, no respondió, canceló viaje, documentación, cupos agotados, cambio de destino, otro + comentario). [ppl-ai-file-upload.s3.amazonaws](https://ppl-ai-file-upload.s3.amazonaws.com/web/direct-files/attachments/4839024/c44a6b77-17f2-4578-82e8-418229e7a672/requerimientos-funcionales.md?AWSAccessKeyId=ASIA2F3EMEYE6WKI6YNO&Signature=NqAaBVAcfCkCVVZzjWd3DRYLE08%3D&x-amz-security-token=IQoJb3JpZ2luX2VjEEQaCXVzLWVhc3QtMSJGMEQCIGl%2F%2FjrVflqR1OF8T2PIzYNsoOKr%2FNhQ0J5IcICmoMwHAiAA7ljlm5KEcrsOwa1p2TEyEHWbvEIC9AVm1cjK0M7oUCrzBAgNEAEaDDY5OTc1MzMwOTcwNSIMFBkRLnfgiv2VK0FZKtAEnKL%2BeDPNFX4%2B6idlxViTRwiWfk3yQRnt10jzlftUQbNX6MIJMXbUdjMnr89nmKNssQ5R9evsc55d0JxflbjV0DKq4bN4hTkktoKjJk0W66ZooKUGkV2afXj9uBgTPvaU31670Fv6UQ6MGYgpL91vsLOOAFG0%2BLZsfzv1QVSUm%2F5W7qXiwQUF0aONfyZDpUeIuoXhwWAc2MgqR2yh%2BFW1u%2Bml3mrgYFgmmyW9K5Ne%2B6%2FXcrwYmBBlj3vVrxer2DjlNbC0PFRbgjxgW3q3Q2o%2BNEfAnAU0p2nFDvLC9vuZHxzDeXGOuMKsUsQFAYbgnwGhhlQhXEs%2FtU0a3nvu3fjxLjaR7Avbyqy6fn9CILq0zvhoviszhN3VDN0l71T7%2BCd%2FWwUurVhGK3tuY88CeMfLdJ9DzVUw9sBcfDmHL7RFZsW66VWj4bWNndW78UlvivDoKJPEDyPTdOZwr%2B7CI8Khi%2FhWzhLGxBckrgMWM9ZfP%2Fzsvot5wd3fHxV4FXpRTwIEKZpTUjuTkdSdZ4D3so6ljzhT5ifaMJSs43x3LniGxNinCmkgcL3D9U%2F6EGptmgQpQYVjOcsRdRb2dwVttE1L8nJk%2BVpADg96w%2FynCqEAoMjQZNKAPlme5zNmk7dsbMowf5WE2nMqwVlXduvpLsJ6lw2VMZGuskwZlTRGzf%2BD7n5DEuOFXFJD%2Ba1B4A%2BO%2FhFHkXvFFT2aj6M1pGzzfu4Ik41hqMXjeUurmUWOGU3FvVhldhi6EZ1O6lI4tnK879UNbHtclmtN2KDGKCOyENX51jD%2FpcfTBjqZAfVOea7pgNko8loNLOK4D9jVDNh0zw406P6rFZZ6vHth%2BK0ZNkbaE%2BXYNPi3vcn9dsPxNUGeFf9X8286HVXOgNfu8cZL4v28xv0D%2BmoP19WQ4xzEEW%2BSZdBmP6WqK%2FMMSzc7eKP2kpNDCLR%2FHqZBRhfe0UuGivHcC2deF9egKQhRz0xgoQ3%2FoUPEE0uD8ADmr%2BtQF%2B2tZuZQIA%3D%3D&Expires=1785848018)
- Mostrar pipeline en vista visual tipo tablero Kanban con columnas por estado.

**Reglas clave:**
- No se puede saltar de “Lead nuevo” a “Cotización enviada” sin pasar por “Lead calificado” (o justificando excepción con comentario obligatorio).
- Para marcar “Venta ganada” se requiere:
  - Reserva asociada.
  - Registro de pago (señal o total).
- Motivo de pérdida es campo obligatorio al pasar a “Venta perdida”.

***

## FRS-008 – Gestión de Procedimientos Comerciales

**Nombre:** Base de Procedimientos Comerciales  
**Objetivo:** Centralizar en el CRM los procedimientos comerciales críticos (equipaje, documentación, servicios especiales, políticas por aerolínea/destino) para que cualquier asesora pueda responder rápidamente sin depender de búsqueda externa.

**Alcance funcional:**
- Crear fichas de procedimiento por:
  - Aerolínea.
  - Destino/país.
  - Tipo de servicio (equipaje, mascotas, cunas, asistencia especial, documentación).
- Cada ficha incluye:
  - Descripción breve.
  - Detalle paso a paso.
  - Costos asociados (ej. cuna: 100 USD; mascota en bodega: 200 USD).
  - Documentación requerida.
  - Restricciones.
  - Fecha de última actualización.
  - Versión.
  - Responsable funcional.
- Búsqueda rápida:
  - Por palabras clave.
  - Por aerolínea.
  - Por destino.
  - Por tipo de procedimiento.
- Integración contextual:
  - Desde cotización/reserva, el sistema sugiere procedimientos relevantes según:
    - Aerolínea seleccionada.
    - Destino del viaje.
    - Respuestas del cliente (mascota, bebé, equipaje extra).
- Flujo de casos especiales:
  - Si no existe procedimiento, permitir crear “Caso pendiente de documentar” con:
    - Descripción del caso.
    - Solución aplicada.
    - Evidencia (link, archivo).
  - Asignar a responsable de conocimiento.
  - Tras validación, convertir en procedimiento formal.

**Reglas clave:**
- Procedimientos críticos deben revisarse como mínimo cada 3 meses.
- Cualquier cambio en procedimientos debe registrar fecha, versión, responsable y motivo.
- El CRM debe notificar al equipo cada vez que se actualiza un procedimiento importante.

***

## FRS-009 – Vista de Continuidad Operativa (Backup)

**Nombre:** Vista de Contexto Rápido / Continuidad  
**Objetivo:** Permitir que una asesora de backup retome un caso en curso en menos de un minuto, con toda la información necesaria para continuar la venta sin pérdida de contexto.

**Alcance funcional:**
- Vista consolidada por oportunidad/cliente que muestre:
  - Última interacción (fecha, canal, resumen).
  - Próxima acción programada.
  - Estado actual del pipeline.
  - Última cotización enviada (link, estado).
  - Itinerario enviado (link).
  - Servicios especiales solicitados (mascota, cuna, equipaje extra, documentación particular).
  - Documentos pendientes.
  - Responsable anterior (asesora principal).
  - Notas destacadas (campo tipo “insights” del cliente).
- Permitir que el backup:
  - Asuma temporalmente la oportunidad (cambio de responsable).
  - Registre nuevas actividades de seguimiento.
  - Actualice cotización si el proceso lo requiere (según reglas).
- Registrar historial de “traspasos” de oportunidades (quién pasa a quién y cuándo).

**Reglas clave:**
- Cualquier cambio de responsable comercial debe quedar registrado en el historial.
- Si una asesora está marcada como “no disponible” (ej. vacaciones), sus oportunidades aparecen en lista de “casos que requieren continuidad” para supervisora/backup.

***

## FRS-010 – Dashboard Comercial y KPIs

**Nombre:** Dashboard Comercial  
**Objetivo:** Proveer una vista ejecutiva con indicadores clave de ventas, reservas y desempeño del equipo comercial, alineada a los KPIs definidos en el PRD. [ppl-ai-file-upload.s3.amazonaws](https://ppl-ai-file-upload.s3.amazonaws.com/web/direct-files/attachments/4839024/c44a6b77-17f2-4578-82e8-418229e7a672/requerimientos-funcionales.md?AWSAccessKeyId=ASIA2F3EMEYE6WKI6YNO&Signature=NqAaBVAcfCkCVVZzjWd3DRYLE08%3D&x-amz-security-token=IQoJb3JpZ2luX2VjEEQaCXVzLWVhc3QtMSJGMEQCIGl%2F%2FjrVflqR1OF8T2PIzYNsoOKr%2FNhQ0J5IcICmoMwHAiAA7ljlm5KEcrsOwa1p2TEyEHWbvEIC9AVm1cjK0M7oUCrzBAgNEAEaDDY5OTc1MzMwOTcwNSIMFBkRLnfgiv2VK0FZKtAEnKL%2BeDPNFX4%2B6idlxViTRwiWfk3yQRnt10jzlftUQbNX6MIJMXbUdjMnr89nmKNssQ5R9evsc55d0JxflbjV0DKq4bN4hTkktoKjJk0W66ZooKUGkV2afXj9uBgTPvaU31670Fv6UQ6MGYgpL91vsLOOAFG0%2BLZsfzv1QVSUm%2F5W7qXiwQUF0aONfyZDpUeIuoXhwWAc2MgqR2yh%2BFW1u%2Bml3mrgYFgmmyW9K5Ne%2B6%2FXcrwYmBBlj3vVrxer2DjlNbC0PFRbgjxgW3q3Q2o%2BNEfAnAU0p2nFDvLC9vuZHxzDeXGOuMKsUsQFAYbgnwGhhlQhXEs%2FtU0a3nvu3fjxLjaR7Avbyqy6fn9CILq0zvhoviszhN3VDN0l71T7%2BCd%2FWwUurVhGK3tuY88CeMfLdJ9DzVUw9sBcfDmHL7RFZsW66VWj4bWNndW78UlvivDoKJPEDyPTdOZwr%2B7CI8Khi%2FhWzhLGxBckrgMWM9ZfP%2Fzsvot5wd3fHxV4FXpRTwIEKZpTUjuTkdSdZ4D3so6ljzhT5ifaMJSs43x3LniGxNinCmkgcL3D9U%2F6EGptmgQpQYVjOcsRdRb2dwVttE1L8nJk%2BVpADg96w%2FynCqEAoMjQZNKAPlme5zNmk7dsbMowf5WE2nMqwVlXduvpLsJ6lw2VMZGuskwZlTRGzf%2BD7n5DEuOFXFJD%2Ba1B4A%2BO%2FhFHkXvFFT2aj6M1pGzzfu4Ik41hqMXjeUurmUWOGU3FvVhldhi6EZ1O6lI4tnK879UNbHtclmtN2KDGKCOyENX51jD%2FpcfTBjqZAfVOea7pgNko8loNLOK4D9jVDNh0zw406P6rFZZ6vHth%2BK0ZNkbaE%2BXYNPi3vcn9dsPxNUGeFf9X8286HVXOgNfu8cZL4v28xv0D%2BmoP19WQ4xzEEW%2BSZdBmP6WqK%2FMMSzc7eKP2kpNDCLR%2FHqZBRhfe0UuGivHcC2deF9egKQhRz0xgoQ3%2FoUPEE0uD8ADmr%2BtQF%2B2tZuZQIA%3D%3D&Expires=1785848018)

**Alcance funcional:**
- Mostrar indicadores agregados:
  - Ventas realizadas.
  - Ventas no concretadas.
  - Tasa de conversión.
  - Tiempo promedio de cierre.
  - Tiempo promedio de primera respuesta.
  - Reservas por mes.
  - Reservas por año.
  - Ventas por asesor.
  - Cotizaciones enviadas.
  - Seguimientos pendientes. [ppl-ai-file-upload.s3.amazonaws](https://ppl-ai-file-upload.s3.amazonaws.com/web/direct-files/attachments/4839024/c44a6b77-17f2-4578-82e8-418229e7a672/requerimientos-funcionales.md?AWSAccessKeyId=ASIA2F3EMEYE6WKI6YNO&Signature=NqAaBVAcfCkCVVZzjWd3DRYLE08%3D&x-amz-security-token=IQoJb3JpZ2luX2VjEEQaCXVzLWVhc3QtMSJGMEQCIGl%2F%2FjrVflqR1OF8T2PIzYNsoOKr%2FNhQ0J5IcICmoMwHAiAA7ljlm5KEcrsOwa1p2TEyEHWbvEIC9AVm1cjK0M7oUCrzBAgNEAEaDDY5OTc1MzMwOTcwNSIMFBkRLnfgiv2VK0FZKtAEnKL%2BeDPNFX4%2B6idlxViTRwiWfk3yQRnt10jzlftUQbNX6MIJMXbUdjMnr89nmKNssQ5R9evsc55d0JxflbjV0DKq4bN4hTkktoKjJk0W66ZooKUGkV2afXj9uBgTPvaU31670Fv6UQ6MGYgpL91vsLOOAFG0%2BLZsfzv1QVSUm%2F5W7qXiwQUF0aONfyZDpUeIuoXhwWAc2MgqR2yh%2BFW1u%2Bml3mrgYFgmmyW9K5Ne%2B6%2FXcrwYmBBlj3vVrxer2DjlNbC0PFRbgjxgW3q3Q2o%2BNEfAnAU0p2nFDvLC9vuZHxzDeXGOuMKsUsQFAYbgnwGhhlQhXEs%2FtU0a3nvu3fjxLjaR7Avbyqy6fn9CILq0zvhoviszhN3VDN0l71T7%2BCd%2FWwUurVhGK3tuY88CeMfLdJ9DzVUw9sBcfDmHL7RFZsW66VWj4bWNndW78UlvivDoKJPEDyPTdOZwr%2B7CI8Khi%2FhWzhLGxBckrgMWM9ZfP%2Fzsvot5wd3fHxV4FXpRTwIEKZpTUjuTkdSdZ4D3so6ljzhT5ifaMJSs43x3LniGxNinCmkgcL3D9U%2F6EGptmgQpQYVjOcsRdRb2dwVttE1L8nJk%2BVpADg96w%2FynCqEAoMjQZNKAPlme5zNmk7dsbMowf5WE2nMqwVlXduvpLsJ6lw2VMZGuskwZlTRGzf%2BD7n5DEuOFXFJD%2Ba1B4A%2BO%2FhFHkXvFFT2aj6M1pGzzfu4Ik41hqMXjeUurmUWOGU3FvVhldhi6EZ1O6lI4tnK879UNbHtclmtN2KDGKCOyENX51jD%2FpcfTBjqZAfVOea7pgNko8loNLOK4D9jVDNh0zw406P6rFZZ6vHth%2BK0ZNkbaE%2BXYNPi3vcn9dsPxNUGeFf9X8286HVXOgNfu8cZL4v28xv0D%2BmoP19WQ4xzEEW%2BSZdBmP6WqK%2FMMSzc7eKP2kpNDCLR%2FHqZBRhfe0UuGivHcC2deF9egKQhRz0xgoQ3%2FoUPEE0uD8ADmr%2BtQF%2B2tZuZQIA%3D%3D&Expires=1785848018)
- Filtros:
  - Rango de fechas.
  - Asesor comercial.
  - Tipo de viaje.
  - Canal de origen del lead.
- Visualizaciones:
  - Gráficos de barras, líneas y tablas resumen.
  - Indicadores tipo “cards” para métricas clave.
- Drill-down:
  - Posibilidad de hacer clic en un KPI para ver detalle (ej. lista de oportunidades que componen esa métrica).

**Reglas clave:**
- Los KPIs deben recalcularse automáticamente con base en los datos del pipeline, cotizaciones, reservas y motivos de pérdida.
- No se permite edición manual de KPIs; cualquier ajuste se hace modificando registros fuente.

***

## FRS-011 – Gestión de Seguimiento Comercial

**Nombre:** Registro y Gestión de Seguimientos  
**Objetivo:** Estructurar todas las actividades de seguimiento para que ninguna oportunidad se enfríe por falta de contacto.

**Alcance funcional:**
- Para cada actividad de seguimiento se registra:
  - Fecha y hora.
  - Canal usado (WhatsApp, llamada, email, otro).
  - Tipo de interacción (llamada, mensaje, reunión).
  - Objeción principal detectada.
  - Competidor mencionado (si aplica).
  - Motivo de espera.
  - Próximo contacto (fecha/hora).
  - Responsable.
  - Estado emocional percibido del cliente (ej. interesado, indeciso, frustrado).
  - Probabilidad de compra actualizada.
- Recordatorios:
  - Generación de tareas para seguimientos futuros.
  - Alertas de oportunidades inactivas (ej. sin actividad X días).
- Vista:
  - Agenda de seguimiento por asesora.
  - Lista de “seguimientos vencidos” y “seguimientos hoy”.

**Reglas clave:**
- Al enviar cotización se debe crear automáticamente una tarea de seguimiento con fecha máxima de respuesta.
- El sistema debe generar alertas para oportunidades sin actividad en un periodo configurable (por ejemplo, 3, 7 y 14 días).

***

## FRS-012 – Gestión de Fidelización y Postviaje

**Nombre:** Módulo de Fidelización  
**Objetivo:** Gestionar la etapa de postviaje para obtener feedback, incentivar recompra y convertir clientes en promotores.

**Alcance funcional:**
- Al cierre del viaje:
  - Enviar encuesta de satisfacción al cliente.
  - Registrar calificación del servicio.
  - Recoger comentarios y posibles problemas.
- Programar acciones de fidelización:
  - Campañas por tipo de cliente (frecuentes, corporativos, familiares).
  - Felicitaciones por cumpleaños.
  - Ofertas especiales postviaje.
- Registrar participación en programas:
  - Puntos, beneficios, descuentos.
  - Historial de recompra.
- Vincular resultados de postviaje con:
  - Segmentación de clientes.
  - Priorización en campañas futuras.

**Reglas clave:**
- La encuesta postviaje debe enviarse dentro de un rango máximo de días después del retorno.
- Clientes con baja calificación deben generar una alerta para seguimiento de calidad y mejora.

***

## FRS-013 – Omnicanalidad e Historial de Interacciones

**Nombre:** Consolidación de Interacciones Omnicanal  
**Objetivo:** Unificar en una ficha de cliente todas las interacciones realizadas por distintos canales.

**Alcance funcional:**
- Registrar:
  - Contactos por web (formularios, reservas online).
  - Conversaciones por WhatsApp (mediante integración).
  - Llamadas (registro manual o a través de integración de telefonía).
  - Interacciones por email.
  - Atención presencial (registro manual).
- Mostrar línea de tiempo:
  - Con orden cronológico de todas las interacciones.
  - Con tipo de evento y resumen.
- Permitir filtros por canal para análisis.

**Reglas clave:**
- Toda nueva interacción debe vincularse a un cliente y/o oportunidad.
- Un mismo cliente puede tener múltiples oportunidades; la vista de historial debe indicar a qué oportunidad está asociada cada interacción.

***


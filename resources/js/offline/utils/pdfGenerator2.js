import jsPDF from 'jspdf'

import autoTable from 'jspdf-autotable'



// Función para cargar imágenes y firmas asíncronas de manera segura en modo offline

const loadImage = async (src) => {

  if (!src) return null

  return new Promise((resolve) => {

    const img = new Image()

    img.crossOrigin = 'anonymous'

    const timeout = setTimeout(() => {

      console.warn(`⏳ Tiempo de espera agotado para la imagen: ${src.substring(0, 40)}...`)

      resolve(null)

    }, 3000)



    img.onload = () => {

      clearTimeout(timeout)

      resolve(img)

    }

    img.onerror = () => {

      clearTimeout(timeout)

      resolve(null)

    }

    img.src = src

  })

}



// Auxiliares de formateo

const formatDate = (dateString) => {

  if (!dateString) return 'N/A'

  try {

    const date = new Date(dateString)

    return date.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' })

  } catch (e) {

    return String(dateString)

  }

}



const formatDecimal = (value, decimals = 2) => {

  if (value === null || value === undefined || value === '') return 'N/A'

  const parsed = parseFloat(value)

  return isNaN(parsed) ? String(value) : parsed.toFixed(decimals)

}



const formatPercentage = (value) => {

  if (value === null || value === undefined || value === '') return '0%'

  const parsed = parseFloat(value)

  return isNaN(parsed) ? '0%' : `${parsed.toFixed(0)}%`

}



// Configuración de criterios de labores

const criteriosConfigGlobal = {

  labor_polinizacion: {

    titulo: "1. Polinización",

    tipo: 'checkbox',

    ponderacion: 33.3333,

    opciones: [

      { index: 1, texto: 'Realiza apertura de bráctea mayor al 80% de la flor' },

      { index: 2, texto: 'Se evidencian racimos con conformación mayor al 70%' },

      { index: 3, texto: 'Lleva registro de campo de la labor' }

    ]

  },

  limpieza_calle: {

    titulo: "2. Limpieza de calles",

    tipo: 'checkbox',

    ponderacion: 33.3333,

    opciones: [

      { index: 1, texto: 'Realiza corte de malezas en el área de la calle' },

      { index: 2, texto: 'El ancho de la calle permite la ejecución' },

      { index: 3, texto: 'El alto de la cobertura no supera los 20 cm' }

    ]

  },

  limpieza_plato: {

    titulo: "3. Limpieza de plato",

    tipo: 'checkbox',

    ponderacion: 33.3333,

    opciones: [

      { index: 1, texto: 'Ancho adecuado (1,5 a 2 m)' },

      { index: 2, texto: 'Libre de hojas y residuos' },

      { index: 3, texto: 'Se realiza recolección de pepa' }

    ]

  },

  poda: {

    titulo: "4. Poda",

    tipo: 'checkbox',

    ponderacion: 33.3333,

    opciones: [

      { index: 1, texto: 'Corte a no más de 4 cm del estípite' },

      { index: 2, texto: 'Cantidad adecuada de hojas' },

      { index: 3, texto: 'No menos de 36 hojas funcionales' }

    ]

  },

  fertilizacion: {

    titulo: "5. Fertilización y enmiendas",

    tipo: 'checkbox',

    ponderacion: 25.0,

    opciones: [

      { index: 1, texto: 'Plan según análisis' },

      { index: 2, texto: 'Realiza aplicación de enmiendas' },

      { index: 3, texto: 'Aplicación en forma y lugar correcto' },

      { index: 4, texto: 'Lleva registros' }

    ]

  },

  ubicacion_tusa_fibra: {

    titulo: "6. Ubicación de biomasa",

    tipo: 'checkbox',

    ponderacion: 33.3333,

    opciones: [

      { index: 1, texto: 'Lleva registros' },

      { index: 2, texto: 'Aplicación alrededor del plato' },

      { index: 3, texto: 'Distribución uniforme' }

    ]

  },

  ubicacion_hoja: {

    titulo: "7. Ubicación de la hoja",

    tipo: 'checkbox',

    ponderacion: 33.3333,

    opciones: [

      { index: 1, texto: 'Aprovechamiento materia orgánica' },

      { index: 2, texto: 'Ubicación en palera' },

      { index: 3, texto: 'Cortes y disposición adecuada' }

    ]

  },

  plantas_nectariferas: {

    titulo: "8. Plantas nectaríferas",

    tipo: 'checkbox',

    ponderacion: 33.3333,

    opciones: [

      { index: 1, texto: 'Área de producción' },

      { index: 2, texto: 'Plantas establecidas' },

      { index: 3, texto: 'Mantenimiento realizado' }

    ]

  },

  cobertura: {

    titulo: "9. Cobertura",

    tipo: 'checkbox',

    ponderacion: 33.3333,

    opciones: [

      { index: 1, texto: 'Cobertura establecida' },

      { index: 2, texto: 'Ubicación calle palera' },

      { index: 3, texto: 'No cuenta con cobertura' }

    ]

  },

  labor_cosecha: {

    titulo: "10. Labor de cosecha",

    tipo: 'checkbox',

    ponderacion: 20.0,

    opciones: [

      { index: 1, texto: 'Diligencia registros' },

      { index: 2, texto: 'Corte adecuado de hojas' },

      { index: 3, texto: 'Dispone hojas cortadas' },

      { index: 4, texto: 'Recolección de pepa' },

      { index: 5, texto: 'Recolección de todos los racimos' }

    ]

  },

  labor_recoleccion_fruta: {

    titulo: "11. Recolección de la fruta",

    tipo: 'select',

    opciones: [

      { index: 1, texto: 'Mismo día (100%)', valorPorcentaje: 100 },

      { index: 2, texto: '1 a 2 días después (50%)', valorPorcentaje: 50 },

      { index: 3, texto: '3 o más días (0%)', valorPorcentaje: 0 }

    ]

  },

  drenajes: {

    titulo: "12. Drenajes",

    tipo: 'checkbox',

    ponderacion: 33.3333,

    opciones: [

      { index: 1, texto: 'Cuenta con sistema de drenajes' },

      { index: 2, texto: 'Mantenimiento realizado' },

      { index: 3, texto: 'Cuenta con paso mular' }

    ]

  }

}



// Mapeo de nombres para mostrar en PDF

const nombresLaboresMapeo = {

  labor_polinizacion: "Polinización",

  limpieza_calle: "Limpieza de Calles",

  limpieza_plato: "Limpieza de Plato",

  poda: "Poda",

  fertilizacion: "Fertilización",

  ubicacion_tusa_fibra: "Ubicación Tusa/Fibra",

  ubicacion_hoja: "Ubicación Hoja",

  plantas_nectariferas: "Plantas Nectaríferas",

  cobertura: "Cobertura",

  labor_cosecha: "Labor Cosecha",

  labor_recoleccion_fruta: "Recolección Fruta",

  drenajes: "Drenajes"

}



export async function generarResumenPDFPalmicultor({ 

  areas = [],

  lotes = [],

  fertilizaciones = [],

  polinizaciones = [],

  sanidad = null,

  suelo = null,

  laboresCultivo = [],

  evaluacionesCosecha = [],

  cierreVisita = {},

  visitaInfo = {},

  criteriosConfig = null,

  headerImagePath = '/images/header.png',

  footerImagePath = '/images/footer.png'

}) {

  try {

    console.log('🔄 Iniciando generación del PDF...')

    const configCriterios = criteriosConfig || criteriosConfigGlobal



    const headerImg = await loadImage(headerImagePath)

    const footerImg = await loadImage(footerImagePath)

    

    const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4', compress: true })

    const pageWidth = doc.internal.pageSize.width

    const pageHeight = doc.internal.pageSize.height

    

    const headerHeight = 40

    const footerHeight = 22

    const margin = { left: 18, right: 18, top: headerHeight + 5, bottom: footerHeight + 8 }

    const contentWidth = pageWidth - margin.left - margin.right

    const contenidoMaxY = pageHeight - margin.bottom

    

    let y = margin.top

    let pageNum = 1

    

    const drawHeader = () => {

      if (headerImg) {

        try {

          doc.addImage(headerImg, 'PNG', 0, 0, pageWidth, headerHeight)

        } catch (e) {

          console.warn('No se pudo cargar el header:', e)

        }

      }

    }

    

    const drawFooter = () => {

      if (footerImg) {

        try {

          doc.addImage(footerImg, 'PNG', 0, pageHeight - footerHeight, pageWidth, footerHeight)

        } catch (e) {

          console.warn('No se pudo cargar el footer:', e)

        }

      }

      doc.setFontSize(8)

      doc.setFont('helvetica', 'normal')

      doc.setTextColor(113, 128, 150)

      doc.text(`Página ${pageNum}`, pageWidth - margin.right, pageHeight - 8, { align: 'right' })

    }

    

    const checkPageBreak = (neededHeight) => {

      if (y + neededHeight > contenidoMaxY) {

        doc.addPage()

        pageNum++

        y = margin.top

        drawHeader()

        drawFooter()

        return true

      }

      return false

    }



    const drawSectionTitle = (title, forceNewPage = false) => {

      if (forceNewPage) {

        doc.addPage()

        pageNum++

        y = margin.top

        drawHeader()

        drawFooter()

      } else {

        checkPageBreak(20)

      }

      y += 4

      doc.setFontSize(13)

      doc.setFont('helvetica', 'bold')

      doc.setTextColor(30, 70, 32)

      doc.text(String(title).toUpperCase(), margin.left, y)

      y += 3

      doc.setDrawColor(30, 70, 32)

      doc.setLineWidth(0.5)

      doc.line(margin.left, y, pageWidth - margin.right, y)

      y += 8

      doc.setTextColor(45, 55, 72)

    }



    // ============================================================

    // DATOS BASE

    // ============================================================

    let loteBase = {}

    let loteNombre = 'N/A'



    if (lotes && lotes.length > 0) {

      const loteEncontrado = lotes[0]

      loteBase = loteEncontrado.formData || loteEncontrado

      loteNombre = loteBase.nombre || loteEncontrado.nombre || 'N/A'

    }



    let totalHaProduccion = 0

    let totalHaDesarrollo = 0

    let totalPalmasProduccion = 0

    let totalPalmasDesarrollo = 0



    if (areas && areas.length > 0) {

      areas.forEach(area => {

        if (area.estado === 'produccion') {

          totalHaProduccion += parseFloat(area.area_palmas_produccion_hectareas) || 0

          totalPalmasProduccion += parseInt(area.numero_palmas_produccion) || 0

        }

        if (area.estado === 'desarrollo') {

          totalHaDesarrollo += parseFloat(area.area_palmas_desarrollo_hectareas) || 0

          totalPalmasDesarrollo += parseInt(area.numero_palmas_desarrollo) || 0

        }

      })

    }



    const haProduccionTotal = (parseFloat(loteBase.ha_produccion_total) || 0) + totalHaProduccion

    const haDesarrolloTotal = (parseFloat(loteBase.ha_desarrollo_total) || 0) + totalHaDesarrollo

    const palmasProduccionTotal = (parseInt(loteBase.palmas_produccion_total) || 0) + totalPalmasProduccion

    const palmasDesarrolloTotal = (parseInt(loteBase.palmas_desarrollo_total) || 0) + totalPalmasDesarrollo

    const areaTotal = haProduccionTotal + haDesarrolloTotal



    // ============================================================

    // ============================================================

// PÁGINA 1 - TÍTULO E INTRODUCCIÓN + BLOQUE 1

// ============================================================

drawHeader()

drawFooter()

y = margin.top + 5



// TÍTULO

doc.setFontSize(16)

doc.setFont('helvetica', 'bold')

doc.setTextColor(30, 70, 32)

doc.text('INFORME DE VISITA TÉCNICA', pageWidth / 2, y, { align: 'center' })

y += 8



// INTRODUCCIÓN

const introText = "Palmas Oleaginosas Bucarelia, en pro de seguir apoyando a sus proveedores de fruto en el fortalecimiento de ser productivos y sostenibles, ha decidido continuar en el año 2026, el convenio con el centro de investigación de Cenipalma, con el fin de generar un impacto positivo en los proveedores de racimo de fruto fresca (RFF) de la compañía. Este convenio tiene como finalidad aumentar la productividad de nuestros proveedores de RFF, basados en una agricultura sostenible y amigable con el medio ambiente. Con este objetivo se continúa con las visitas de acompañamiento técnico, agronómico, social y ambiental, brindando apoyo en las labores relacionadas con estos componentes; así mismo impulsar a los proveedores a la adopción de nuevas tecnologías en sus plantaciones, con el único de fin de alcanzar las metas propuestas y alcanzar la sostenibilidad de sus cultivos."



autoTable(doc, {

  startY: y,

  body: [[introText]],

  theme: 'plain',

  styles: {

    fontSize: 9.5,

    cellPadding: 0,

    textColor: [50, 50, 50],

    fontStyle: 'normal',

    valign: 'top',

    halign: 'justify',

    lineColor: [255, 255, 255],

    fillColor: [255, 255, 255]

  },

  columnStyles: { 0: { cellWidth: 'auto' } },

  margin: { left: margin.left, right: margin.right }

})

y = doc.lastAutoTable.finalY + 6  // ✅ Reducido de 10 a 6



// ============================================================

// BLOQUE 1: DATOS GENERALES (Plantación, Lotes, Áreas, Suelo)

// ============================================================

// ✅ ELIMINAR EL 'true' - NO FORZAR SALTO DE PÁGINA

drawSectionTitle('1. DATOS GENERALES DE LA FINCA')  // Sin true



// Tabla principal

const pProv = visitaInfo?.proveedor?.proveedor_nombre || visitaInfo?.proveedor_nombre || 'N/A'

const pPlan = visitaInfo?.plantacion?.nombre || visitaInfo?.plantacion_nombre || 'N/A'

const pUbic = visitaInfo?.ubicacion || 'N/A'

const pTecn = visitaInfo?.tecnico?.name || visitaInfo?.tecnico_nombre || 'N/A'

const pFech = formatDate(visitaInfo?.fecha)



autoTable(doc, {

  startY: y,

  head: [['PROVEEDOR', 'PLANTACIÓN', 'UBICACIÓN', 'TÉCNICO', 'FECHA']],

  body: [[String(pProv), String(pPlan), String(pUbic), String(pTecn), String(pFech)]],

  theme: 'grid',

  styles: { fontSize: 9, cellPadding: 4, fontStyle: 'bold' },

  headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },

  margin: { left: margin.left, right: margin.right }

})

y = doc.lastAutoTable.finalY + 4  // ✅ Reducido de 6 a 4



// Lote e indicadores

doc.setFont('helvetica', 'bold').setFontSize(10)

doc.setTextColor(30, 70, 32)

doc.text(`Lote: ${String(loteNombre).toUpperCase()}`, margin.left, y)

y += 4



const loteInfoData = [

  ['Área Total', `${formatDecimal(areaTotal)} Ha`, 'Ciclos Cosecha', loteBase.ciclos_cosecha || 'N/A'],

  ['Prod. Mensual', `${loteBase.produccion_mensual || 'N/A'} Ton`, 'Palmas Prod.', palmasProduccionTotal || 'N/A'],

  ['Ha. Producción', `${formatDecimal(haProduccionTotal)} Ha`, 'Ha. Desarrollo', `${formatDecimal(haDesarrolloTotal)} Ha`],

  ['Palmas Des.', palmasDesarrolloTotal || 'N/A', 'Plantación ID', loteBase.plantacion_id || 'N/A']

]



autoTable(doc, {

  startY: y,

  body: loteInfoData,

  theme: 'grid',

  styles: { fontSize: 8.5, cellPadding: 3 },

  columnStyles: {

    0: { fontStyle: 'bold', fillColor: [245, 247, 250], cellWidth: 40 },

    1: { cellWidth: 45 },

    2: { fontStyle: 'bold', fillColor: [245, 247, 250], cellWidth: 40 },

    3: { cellWidth: 45 }

  },

  margin: { left: margin.left, right: margin.right }

})

y = doc.lastAutoTable.finalY + 4  // ✅ Reducido de 6 a 4



// Áreas - TABLA TRANSPUESTA CON TODOS LOS CAMPOS
if (areas && areas.length > 0) {
  doc.setFont('helvetica', 'bold').setFontSize(9.5)
  doc.setTextColor(30, 70, 32)
  doc.text('Áreas Evaluadas:', margin.left, y)
  y += 4

  // Construir la tabla transpuesta
  const headRow = ['Campo'];
  areas.forEach((area, idx) => {
    headRow.push(`Area #${idx + 1}`);
  });

  const bodyRows = [];
  
  // 🔥 TODOS LOS CAMPOS - Completos y sin emojis para evitar problemas
  const campos = [
    { key: 'variedad', label: 'Variedad' },
    { key: 'material', label: 'Material' },
    { key: 'anio_siembra', label: 'Año Siembra' },
    { key: 'estado', label: 'Estado' },
    // 🔥 Campos de PRODUCCION
    { key: 'ha_produccion', label: 'Ha Produccion' },
    { key: 'palmas_produccion', label: 'Palmas Produccion' },
    // 🔥 Campos de DESARROLLO
    { key: 'ha_desarrollo', label: 'Ha Desarrollo' },
    { key: 'palmas_desarrollo', label: 'Palmas Desarrollo' },
    // 🔥 Underplanting
    { key: 'underplanting', label: 'Underplanting' },
    { key: 'n_plantas', label: 'N Plantas OP' },
    { key: 'estado_op', label: 'Estado OP' }
  ];

  campos.forEach(campo => {
    const row = [campo.label];
    
    areas.forEach(area => {
      const esProduccion = area.estado === 'produccion';
      let valor = '';
      
      switch(campo.key) {
        case 'variedad':
          valor = area.variedad || 'No registra';
          break;
        case 'material':
          valor = area.material || 'No registra';
          break;
        case 'anio_siembra':
          valor = area.anio_siembra || 'No registra';
          break;
        case 'estado':
          valor = esProduccion ? 'Produccion' : 'Desarrollo';
          break;
        // 🔥 PRODUCCION
        case 'ha_produccion':
          valor = esProduccion && area.area_palmas_produccion_hectareas 
            ? formatDecimal(area.area_palmas_produccion_hectareas) 
            : 'No registra';
          break;
        case 'palmas_produccion':
          valor = esProduccion && area.numero_palmas_produccion 
            ? area.numero_palmas_produccion 
            : 'No registra';
          break;
        // 🔥 DESARROLLO
        case 'ha_desarrollo':
          valor = !esProduccion && area.area_palmas_desarrollo_hectareas 
            ? formatDecimal(area.area_palmas_desarrollo_hectareas) 
            : 'No registra';
          break;
        case 'palmas_desarrollo':
          valor = !esProduccion && area.numero_palmas_desarrollo 
            ? area.numero_palmas_desarrollo 
            : 'No registra';
          break;
        // 🔥 UNDERPLANTING
        case 'underplanting':
          valor = area.aplica_orden_plantis ? 'Si' : 'No';
          break;
        case 'n_plantas':
          valor = area.aplica_orden_plantis && area.numero_plantas_orden_plantis 
            ? area.numero_plantas_orden_plantis 
            : 'No registra';
          break;
        case 'estado_op':
          valor = area.aplica_orden_plantis && area.estado_orden_plantis 
            ? area.estado_orden_plantis 
            : 'No registra';
          break;
        default:
          valor = 'No registra';
      }
      
      row.push(valor);
    });
    
    bodyRows.push(row);
  });

  // Calcular anchos
  const numAreas = areas.length;
  const anchoCampo = 32;
  const anchoArea = Math.min(26, (190 - anchoCampo - 20) / numAreas);
  
  const columnStyles = {
    0: { cellWidth: anchoCampo, fontStyle: 'bold', fillColor: [235, 245, 235] }
  };
  
  for (let i = 1; i <= numAreas; i++) {
    columnStyles[i] = { cellWidth: anchoArea };
  }

  // Generar la tabla
  autoTable(doc, {
    startY: y,
    head: [headRow],
    body: bodyRows,
    theme: 'grid',
    headStyles: { 
      fillColor: [30, 70, 32], 
      textColor: [255, 255, 255],
      fontSize: 7,
      halign: 'center',
      cellPadding: 2,
      fontStyle: 'bold'
    },
    styles: { 
      fontSize: 6.5, 
      cellPadding: 2,
      halign: 'center',
      valign: 'middle'
    },
    columnStyles: columnStyles,
    tableWidth: 'auto',
    margin: { left: margin.left, right: margin.right },
    bodyStyles: {
      valign: 'middle',
      overflow: 'linebreak'
    },
    // 🔥 Colores para mejor legibilidad
    didParseCell: function(data) {
      if (data.section === 'body') {
        if (data.column.index === 0) {
          data.cell.styles.fillColor = [235, 245, 235];
          data.cell.styles.fontStyle = 'bold';
          data.cell.styles.halign = 'left';
        } else if (data.row.index % 2 === 0) {
          data.cell.styles.fillColor = [248, 251, 248];
        }
        
        // 🔥 Resaltar valores "No registra" en gris claro
        if (data.cell.raw === 'No registra') {
          data.cell.styles.textColor = [150, 150, 150];
          data.cell.styles.fontStyle = 'italic';
        }
        
        // 🔥 Resaltar "Si" en verde y "No" en rojo
        if (data.cell.raw === 'Si') {
          data.cell.styles.textColor = [46, 125, 50];
          data.cell.styles.fontStyle = 'bold';
        }
        if (data.cell.raw === 'No') {
          data.cell.styles.textColor = [198, 40, 40];
        }
      }
    }
  });
  
  y = doc.lastAutoTable.finalY + 4
}


// Suelo

if (suelo) {

  doc.setFont('helvetica', 'bold').setFontSize(9.5)

  doc.setTextColor(30, 70, 32)

  doc.text('Suelo:', margin.left, y)

  y += 4



  const sueloData = [

    ['Análisis Foliar', suelo.analisis_foliar || 'N/A'],

    ['Análisis Suelo', suelo.analisis_suelo || suelo.alanalisis_suelo || 'N/A'],

    ['Tipo Suelo', suelo.tipo_suelo || 'N/A']

  ]



  autoTable(doc, {

    startY: y,

    body: sueloData,

    theme: 'grid',

    styles: { fontSize: 8, cellPadding: 2.5 },

    columnStyles: { 0: { fontStyle: 'bold', fillColor: [245, 247, 250], width: 45 } },

    margin: { left: margin.left, right: margin.right }

  })

  y = doc.lastAutoTable.finalY + 4

}



    // ============================================================

    // BLOQUE 2: FERTILIZACIÓN, POLINIZACIÓN Y SANIDAD

    // ============================================================

    drawSectionTitle('2. NUTRICIÓN, POLINIZACIÓN Y SANIDAD', true)



    // 2.1 Fertilización

    if (fertilizaciones && fertilizaciones.length > 0) {

      doc.setFont('helvetica', 'bold').setFontSize(10)

      doc.setTextColor(30, 70, 32)

      doc.text('Fertilización Aplicada:', margin.left, y)

      y += 4



      fertilizaciones.forEach((fert, idx) => {

        const fechaDiagnostico = formatDate(fert.fecha_fertilizacion)

        doc.setFont('helvetica', 'bold').setFontSize(8)

        doc.setTextColor(45, 55, 72)

        doc.text(`Aplicación #${idx + 1} - ${fechaDiagnostico}`, margin.left, y)

        y += 4



        const fertData = fert.fertilizantes || []

        const tableBody = fertData.map(item => [

          item.nombre || 'N/A',

          item.cantidad || 'N/A',

          item.unidad_medida || 'N/A',

          formatDate(item.fecha_aplicacion) || 'N/A'

        ])



        if (tableBody.length > 0) {

          autoTable(doc, {

            startY: y,

            head: [['Fertilizante', 'Cantidad', 'Unidad', 'Fecha']],

            body: tableBody,

            theme: 'grid',

            headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },

            styles: { fontSize: 7.5, cellPadding: 2 },

            margin: { left: margin.left, right: margin.right }

          })

          y = doc.lastAutoTable.finalY + 4

        }

      })

    }



    // 2.2 Polinización

    if (polinizaciones && polinizaciones.length > 0) {

      const poli = polinizaciones[0] || {}

      doc.setFont('helvetica', 'bold').setFontSize(10)

      doc.setTextColor(30, 70, 32)

      doc.text('Polinización:', margin.left, y)

      y += 4



      const poliData = [

        ['Fecha Muestreo', formatDate(poli.fecha)],

        ['N° Pases', poli.n_pases || 'N/A'],

        ['Ciclos Ronda', poli.ciclos_ronda || 'N/A'],

        ['Inductor (ANA)', `${poli.ana || 'N/A'} (${poli.tipo_ana || 'N/A'})`],

        ['Mezcla Talco', `${poli.talco || 'N/A'} kg`]

      ]



      autoTable(doc, {

        startY: y,

        body: poliData,

        theme: 'grid',

        styles: { fontSize: 8, cellPadding: 2.5 },

        columnStyles: { 0: { fontStyle: 'bold', width: 40, fillColor: [245, 247, 250] } },

        margin: { left: margin.left, right: margin.right }

      })

      y = doc.lastAutoTable.finalY + 4

    }



    // 2.3 Sanidad

    if (sanidad) {

      doc.setFont('helvetica', 'bold').setFontSize(10)

      doc.setTextColor(30, 70, 32)

      doc.text('Estado Sanitario:', margin.left, y)

      y += 4



      const sanidadResumen = [

        ['Censo enfermedades', sanidad.censo_enfermedades ? 'Sí' : 'No'],

        ['Ciclos lectura enfermedades', sanidad.ciclos_lectura_enfermedades || 'N/A'],

        ['Ciclos lectura plagas', sanidad.ciclos_lectura_plagas || 'N/A'],

        ['Otros Hallazgos', sanidad.otros || 'N/A']

      ]



      autoTable(doc, {

        startY: y,

        body: sanidadResumen,

        theme: 'grid',

        styles: { fontSize: 8, cellPadding: 2.5 },

        columnStyles: { 0: { fontStyle: 'bold', width: 45, fillColor: [245, 247, 250] } },

        margin: { left: margin.left, right: margin.right }

      })

      y = doc.lastAutoTable.finalY + 4



      // Enfermedades

      if (sanidad.enfermedades && sanidad.enfermedades.length > 0) {

        doc.setFont('helvetica', 'italic').setFontSize(8)

        doc.setTextColor(45, 55, 72)

        doc.text('Enfermedades:', margin.left, y)

        y += 3



        const enfData = sanidad.enfermedades.map(enf => [

          enf.nombre || 'N/A',

          `${enf.estado || 0}%`

        ])



        autoTable(doc, {

          startY: y,

          head: [['Enfermedad', 'Incidencia']],

          body: enfData,

          theme: 'grid',

          headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },

          styles: { fontSize: 7.5, cellPadding: 2 },

          margin: { left: margin.left, right: margin.right }

        })

        y = doc.lastAutoTable.finalY + 3

      }



      // Plagas

      if (sanidad.plagas && sanidad.plagas.length > 0) {

        doc.setFont('helvetica', 'italic').setFontSize(8)

        doc.setTextColor(45, 55, 72)

        doc.text('Plagas:', margin.left, y)

        y += 3



        const plagasData = sanidad.plagas.map(plaga => [

          plaga.nombre || 'N/A',

          plaga.estado || 'N/A',

          plaga.instar || 'N/A'

        ])



        autoTable(doc, {

          startY: y,

          head: [['Plaga', 'Nivel', 'Instar']],

          body: plagasData,

          theme: 'grid',

          headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },

          styles: { fontSize: 7.5, cellPadding: 2 },

          margin: { left: margin.left, right: margin.right }

        })

        y = doc.lastAutoTable.finalY + 3

      }



      // Trampas

      if (sanidad.trampas && sanidad.trampas.length > 0) {

        doc.setFont('helvetica', 'italic').setFontSize(8)

        doc.setTextColor(45, 55, 72)

        doc.text('Trampas Rhynchophorus:', margin.left, y)

        y += 3



        const trampasData = sanidad.trampas.map(trampa => [

          trampa.ciclos || 'N/A',

          trampa.machos || '0',

          trampa.hembras || '0'

        ])



        autoTable(doc, {

          startY: y,

          head: [['Ciclos', 'Machos', 'Hembras']],

          body: trampasData,

          theme: 'grid',

          headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },

          styles: { fontSize: 7.5, cellPadding: 2 },

          margin: { left: margin.left, right: margin.right }

        })

        y = doc.lastAutoTable.finalY + 4

      }



      // Observaciones de sanidad

      if (sanidad.observaciones) {

        doc.setFont('helvetica', 'italic').setFontSize(8)

        doc.setTextColor(45, 55, 72)

        doc.text('Observaciones Sanidad:', margin.left, y)

        y += 3

        

        const obsLines = doc.splitTextToSize(sanidad.observaciones, contentWidth - 4)

        doc.setFont('helvetica', 'normal').setFontSize(8)

        doc.setTextColor(50, 50, 50)

        obsLines.forEach((line, index) => {

          const lineY = y + (index * 4.5)

          doc.text(line, margin.left + 2, lineY, { align: 'justify' })

        })

        y += (obsLines.length * 4.5) + 6

      }

    }



// BLOQUE 3: EVALUACIÓN DE LABORES DE CULTIVO (VERSIÓN PROFESIONAL)

// ============================================================

if (laboresCultivo && laboresCultivo.length > 0) {

  drawSectionTitle('3. EVALUACIÓN DE LABORES DE CULTIVO')

  

  laboresCultivo.forEach((labor, idxL) => {

    const lFormData = labor.formData || labor

    const lDetalles = labor.data?.detalles || lFormData.detalles || {}

    const lPorcentajes = labor.data?.porcentajes || lFormData.porcentajes || {}

    

    let loteNombreVisual = lFormData.lote || labor.lote || `Lote #${idxL + 1}`

    let tipoPlanta = labor.data?.tipo_planta || lFormData.tipo_planta || 'N/A'



    // Encabezado

    checkPageBreak(10)

    doc.setFillColor(230, 242, 233)

    doc.rect(margin.left, y - 2, contentWidth, 9, 'F')

    doc.setFont('helvetica', 'bold').setFontSize(10.5)

    doc.setTextColor(30, 70, 32)

    doc.text(`Registro #${idxL + 1} | Lote: ${String(loteNombreVisual).toUpperCase()} | Planta: ${String(tipoPlanta)}`, margin.left + 4, y + 5)

    y += 11



    // Construir filas

    const laboresKeys = Object.keys(configCriterios)

    const tableRows = []

    

    laboresKeys.forEach((keyLabor) => {

      const nombreVisualLabor = nombresLaboresMapeo[keyLabor] || keyLabor

      const porcentajeCumplimiento = lPorcentajes[keyLabor] !== undefined ? lPorcentajes[keyLabor] : '0'

      const opcionesLabor = configCriterios[keyLabor]?.opciones || []

      const respuestasUsuario = lDetalles[keyLabor] || {}

      

      let cumplidos = 0

      let noCumplidos = 0

      let incumplidosTextos = []

      

      opcionesLabor.forEach((opcion) => {

        const cumple = respuestasUsuario[opcion.index] === true || 

                       respuestasUsuario[opcion.index] === 'true' || 

                       respuestasUsuario[String(opcion.index)] === true ||

                       respuestasUsuario[String(opcion.index)] === 'true'

        if (cumple) {

          cumplidos++

        } else {

          noCumplidos++

          let texto = opcion.texto || ''

          if (texto.length > 25) texto = texto.substring(0, 22) + '...'

          incumplidosTextos.push(texto)

        }

      })

      

      const total = opcionesLabor.length

      const pctNum = parseFloat(porcentajeCumplimiento)

      

      let estado = ''

      if (noCumplidos === 0) {

        estado = 'Completo'

      } else if (noCumplidos <= 2) {

        estado = 'Parcial'

      } else {

        estado = 'Pendiente'

      }

      

      let colorEstado = [46, 125, 50]

      if (estado === 'Pendiente') colorEstado = [198, 40, 40]

      else if (estado === 'Parcial') colorEstado = [255, 193, 7]

      

      let detalle = ''

      if (noCumplidos === 0) {

        detalle = 'Todos los criterios cumplen'

      } else if (noCumplidos === 1) {

        detalle = `Falta: ${incumplidosTextos[0]}`

      } else if (noCumplidos <= 3) {

        detalle = `Faltan: ${incumplidosTextos.join('; ')}`

      } else {

        detalle = `${noCumplidos} criterios por cumplir`

      }

      

      tableRows.push([

        nombreVisualLabor,

        {

          content: `${formatPercentage(porcentajeCumplimiento)} (${cumplidos}/${total})`,

          styles: { textColor: colorEstado, fontStyle: 'bold' }

        },

        {

          content: detalle,

          styles: { textColor: colorEstado }

        }

      ])

    })



    // Tabla profesional

    autoTable(doc, {

      startY: y,

      head: [['Labor', 'Cumplimiento', 'Estado / Detalle']],

      body: tableRows,

      theme: 'grid',

      headStyles: { 

        fillColor: [30, 70, 32], 

        textColor: [255, 255, 255],

        fontStyle: 'bold',

        fontSize: 8.5

      },

      styles: { 

        fontSize: 8, 

        cellPadding: 3.5,

        valign: 'middle'

      },

      columnStyles: {

        0: { cellWidth: 38, fontStyle: 'bold' },

        1: { cellWidth: 30, halign: 'center' },

        2: { cellWidth: 'auto' }

      },

      margin: { left: margin.left, right: margin.right }

    })

    y = doc.lastAutoTable.finalY + 6

  })

} // ✅ CIERRA EL BLOQUE 3





    // ============================================================

    // EVALUACIÓN DE COSECHA (después de labores)

    // ============================================================

    if (evaluacionesCosecha && evaluacionesCosecha.length > 0) {

      drawSectionTitle('EVALUACIÓN DE COSECHA')

      

      const cosechaResumen = evaluacionesCosecha.map((evalC, idx) => [

        `#${idx + 1}`,

        evalC.variedad_fruto || 'N/A',

        evalC.cantidad_racimos || '0',

        `${evalC.maduro || 0}%`,

        `${evalC.verde || 0}%`,

        `${evalC.sobremaduro || 0}%`,

        evalC.conformacion || 'N/A'

      ])



      autoTable(doc, {

        startY: y,

        head: [['#', 'Variedad', 'Racimos', 'Maduros', 'Verdes', 'Sobremad.', 'Conformación']],

        body: cosechaResumen,

        theme: 'grid',

        headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },

        styles: { fontSize: 7.5, cellPadding: 2 },

        margin: { left: margin.left, right: margin.right }

      })

      y = doc.lastAutoTable.finalY + 6



      // Comentarios de cosecha

      evaluacionesCosecha.forEach((evalC, idx) => {

        if (evalC.observaciones) {

          doc.setFont('helvetica', 'italic').setFontSize(8)

          doc.setTextColor(45, 55, 72)

          doc.text(`Observaciones Evaluación #${idx + 1}:`, margin.left, y)

          y += 4

          

          const obsLines = doc.splitTextToSize(evalC.observaciones, contentWidth - 4)

          doc.setFont('helvetica', 'normal').setFontSize(8)

          doc.setTextColor(50, 50, 50)

          obsLines.forEach((line, index) => {

            const lineY = y + (index * 4)

            doc.text(line, margin.left + 2, lineY, { align: 'justify' })

          })

          y += (obsLines.length * 4) + 4

        }

      })

    }



    // ============================================================

   // ============================================================

// RECOMENDACIONES PRIORITARIAS - CON VIÑETAS

// ============================================================

if (laboresCultivo && laboresCultivo.length > 0) {

  const primeraLabor = laboresCultivo[0]

  const lFormData = primeraLabor.formData || primeraLabor

  const lPorcentajes = primeraLabor.data?.porcentajes || lFormData.porcentajes || {}



  const laboresConPct = [

    { key: 'labor_polinizacion', label: 'Polinización', pct: parseFloat(lPorcentajes.labor_polinizacion || 0) },

    { key: 'limpieza_calle', label: 'Limpieza Calles', pct: parseFloat(lPorcentajes.limpieza_calle || 0) },

    { key: 'limpieza_plato', label: 'Limpieza Plato', pct: parseFloat(lPorcentajes.limpieza_plato || 0) },

    { key: 'poda', label: 'Poda', pct: parseFloat(lPorcentajes.poda || 0) },

    { key: 'fertilizacion', label: 'Fertilización', pct: parseFloat(lPorcentajes.fertilizacion || 0) },

    { key: 'ubicacion_tusa_fibra', label: 'Ubicación Tusa/Fibra', pct: parseFloat(lPorcentajes.ubicacion_tusa_fibra || 0) },

    { key: 'ubicacion_hoja', label: 'Ubicación Hoja', pct: parseFloat(lPorcentajes.ubicacion_hoja || 0) },

    { key: 'plantas_nectariferas', label: 'Plantas Nectaríferas', pct: parseFloat(lPorcentajes.plantas_nectariferas || 0) },

    { key: 'cobertura', label: 'Cobertura', pct: parseFloat(lPorcentajes.cobertura || 0) },

    { key: 'labor_cosecha', label: 'Labor Cosecha', pct: parseFloat(lPorcentajes.labor_cosecha || 0) },

    { key: 'drenajes', label: 'Drenajes', pct: parseFloat(lPorcentajes.drenajes || 0) }

  ].sort((a, b) => a.pct - b.pct).slice(0, 3)



  drawSectionTitle('RECOMENDACIONES PRIORITARIAS')

  y += 2



  // Usar autoTable con diseño limpio

  const recomendacionesData = laboresConPct.map((item, index) => {

    const nivel = index === 0 ? '● Crítico' : index === 1 ? '○ Importante' : '○ Mejorable'

    return [

      `${index + 1}.`,

      item.label,

      `${item.pct}%`,

      nivel

    ]

  })



  autoTable(doc, {

    startY: y,

    head: [['#', 'Labor', 'Cumplimiento', 'Nivel de Atención']],

    body: recomendacionesData,

    theme: 'grid',

    headStyles: { 

      fillColor: [30, 70, 32], 

      textColor: [255, 255, 255],

      fontStyle: 'bold'

    },

    styles: { fontSize: 8.5, cellPadding: 4 },

    columnStyles: {

      0: { cellWidth: 15 },

      1: { cellWidth: 55 },

      2: { cellWidth: 35 },

      3: { cellWidth: 50 }

    },

    margin: { left: margin.left, right: margin.right }

  })

  y = doc.lastAutoTable.finalY + 6

}



    // ============================================================

    // DESCRIPCIÓN DE LA VISITA

    // ============================================================

    const descText = cierreVisita?.observaciones_finales || 

                    `Se realizó un recorrido de campo el ${formatDate(visitaInfo?.fecha)}, en compañía del administrador y representantes de la unidad de asistencia. La visita se realizó en la plantación ${visitaInfo?.plantacion?.nombre || 'N/A'} con el objetivo de hacer un diagnóstico de las labores del cultivo relacionadas con la cosecha, labores de mantenimiento, y sanidad del cultivo.`



    drawSectionTitle('DESCRIPCIÓN DE LA VISITA')



    autoTable(doc, {

      startY: y,

      body: [[descText]],

      theme: 'plain',

      styles: {

        fontSize: 9.5,

        cellPadding: 2,

        textColor: [50, 50, 50],

        fontStyle: 'normal',

        valign: 'top',

        halign: 'justify',

        lineColor: [255, 255, 255],

        fillColor: [255, 255, 255]

      },

      columnStyles: { 0: { cellWidth: 'auto' } },

      margin: { left: margin.left, right: margin.right }

    })

    y = doc.lastAutoTable.finalY + 10



    // ============================================================

    // OBSERVACIONES FINALES

    // ============================================================

    const obsText = cierreVisita?.observaciones_finales || 'Sin observaciones registradas.'

    drawSectionTitle('OBSERVACIONES FINALES')



    autoTable(doc, {

      startY: y,

      body: [[obsText]],

      theme: 'plain',

      styles: {

        fontSize: 9.5,

        cellPadding: 2,

        textColor: [50, 50, 50],

        fontStyle: 'normal',

        valign: 'top',

        halign: 'justify',

        lineColor: [255, 255, 255],

        fillColor: [255, 255, 255]

      },

      columnStyles: { 0: { cellWidth: 'auto' } },

      margin: { left: margin.left, right: margin.right }

    })

    y = doc.lastAutoTable.finalY + 10



    // ============================================================

    // RECOMENDACIONES TÉCNICAS COMPLETAS

    // ============================================================

    let recsText = 'Sin recomendaciones registradas.'

    if (cierreVisita && cierreVisita.recomendaciones) {

      if (typeof cierreVisita.recomendaciones === 'object') {

        recsText = cierreVisita.recomendaciones.recomendaciones || cierreVisita.recomendaciones.texto || JSON.stringify(cierreVisita.recomendaciones)

      } else {

        recsText = String(cierreVisita.recomendaciones)

      }

    }



    drawSectionTitle('RECOMENDACIONES TÉCNICAS')



    autoTable(doc, {

      startY: y,

      body: [[recsText]],

      theme: 'plain',

      styles: {

        fontSize: 9.5,

        cellPadding: 2,

        textColor: [50, 50, 50],

        fontStyle: 'normal',

        valign: 'top',

        halign: 'justify',

        lineColor: [255, 255, 255],

        fillColor: [255, 255, 255]

      },

      columnStyles: { 0: { cellWidth: 'auto' } },

      margin: { left: margin.left, right: margin.right }

    })

    y = doc.lastAutoTable.finalY + 15



    // ============================================================

    // IMÁGENES

    // ============================================================

    const imagenes = cierreVisita?.imagenes || []

    

    if (imagenes && imagenes.length > 0) {

      drawSectionTitle('REGISTRO FOTOGRÁFICO', true)

      

      for (let index = 0; index < imagenes.length; index++) {

        const item = imagenes[index]

        const imgSrc = item?.url || item?.base64 || item

        const imgDesc = item?.descripcion || `Foto #${index + 1}`

        

        if (imgSrc && typeof imgSrc === 'string' && imgSrc.length > 10) {

          try {

            const imgLoaded = await loadImage(imgSrc)

            if (imgLoaded) {

              const imgWidth = 75

              const imgHeight = 58

              const col = index % 2

              const xPos = margin.left + (col * (imgWidth + 12))

              

              if (col === 0) {

                checkPageBreak(imgHeight + 30)

              }

              

              doc.setDrawColor(200, 200, 200)

              doc.setLineWidth(0.3)

              doc.rect(xPos - 2, y - 2, imgWidth + 4, imgHeight + 20)

              

              try {

                doc.addImage(imgLoaded, 'JPEG', xPos, y, imgWidth, imgHeight)

                doc.setFont('helvetica', 'bold').setFontSize(7.5)

                doc.setTextColor(60, 60, 60)

                const descSplit = doc.splitTextToSize(imgDesc, imgWidth)

                doc.text(descSplit, xPos, y + imgHeight + 4)

                

                if (col === 1 || index === imagenes.length - 1) {

                  y += imgHeight + 22

                }

              } catch (err) {

                console.warn("No se pudo insertar la imagen:", err)

              }

            }

          } catch (e) {

            console.warn("Error al cargar imagen:", e)

          }

        }

      }

    }



    // ============================================================

    // FIRMAS

    // ============================================================

    drawSectionTitle('VALIDACIÓN Y CONFORMIDAD', true)

    y += 10



    doc.setDrawColor(100, 100, 100)

    doc.setLineWidth(0.4)

    const lineW = 55

    const xFirma1 = margin.left

    const xFirma2 = margin.left + (contentWidth / 2) - (lineW / 2)

    const xFirma3 = pageWidth - margin.right - lineW



    // FIRMA 1 - TÉCNICO RESPONSABLE

    const fTecnicoSrc = cierreVisita?.firma_responsable || visitaInfo?.firma_tecnico

    if (fTecnicoSrc) {

      const imgT = await loadImage(fTecnicoSrc)

      if (imgT) {

        try {

          doc.addImage(imgT, 'PNG', xFirma1 + 5, y - 20, lineW - 10, 18)

        } catch (e) {}

      }

    }

    doc.line(xFirma1, y, xFirma1 + lineW, y)

    y += 5

    doc.setFont('helvetica', 'bold').setFontSize(9)

    doc.setTextColor(60, 60, 60)

    doc.text('TÉCNICO RESPONSABLE', xFirma1 + (lineW / 2), y, { align: 'center' })

    y += 14



    // FIRMA 2 - REPRESENTANTE FINCA

    const fProveedorSrc = cierreVisita?.firma_recibe || visitaInfo?.firma_proveedor

    if (fProveedorSrc) {

      const imgP = await loadImage(fProveedorSrc)

      if (imgP) {

        try {

          doc.addImage(imgP, 'PNG', xFirma2 + 5, y - 20, lineW - 10, 18)

        } catch (e) {}

      }

    }

    doc.line(xFirma2, y, xFirma2 + lineW, y)

    y += 5

    doc.text('REPRESENTANTE FINCA', xFirma2 + (lineW / 2), y, { align: 'center' })

    y += 14



    // FIRMA 3 - TESTIGO AUTORIZADO

    const fTestigoSrc = cierreVisita?.firma_testigo

    if (fTestigoSrc) {

      const imgTest = await loadImage(fTestigoSrc)

      if (imgTest) {

        try {

          doc.addImage(imgTest, 'PNG', xFirma3 + 5, y - 20, lineW - 10, 18)

        } catch (e) {}

      }

    }

    doc.line(xFirma3, y, xFirma3 + lineW, y)

    y += 5

    doc.text('TESTIGO AUTORIZADO', xFirma3 + (lineW / 2), y, { align: 'center' })



    // ============================================================

    // FINALIZAR PDF

    // ============================================================

    const totalPages = doc.internal.getNumberOfPages()

    for (let i = 1; i <= totalPages; i++) {

      doc.setPage(i)

      drawFooter()

    }

    

    const nombreArchivo = `Informe_Visita_${String(visitaInfo?.plantacion?.nombre || 'finca').trim().replace(/\s+/g, '_')}.pdf`

    doc.save(nombreArchivo)

    console.log('✅ PDF generado exitosamente')

    return true



  } catch (error) {

    console.error('❌ Error general en pdfGenerator.js:', error)

    throw error

  }

}
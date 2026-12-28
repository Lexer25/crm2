<?php
/**Форма для выбора параметров отчета о выданных карта в бюро пропусков
 * 
 * 13.02.2026 
 * 
 */

 $user=new User();
$reportdatestart = isset($params['reportdatestart']) ? $params['reportdatestart'] : Date::formatted_time('now', "d.m.Y");
$reportdateend = isset($params['reportdateend']) ? $params['reportdateend'] : Date::formatted_time('tomorrow', "d.m.Y");

// Время начала и окончания периода. По умолчанию 00:00 — как раньше, когда выбиралась только дата.
$reportdatestart_hour = isset($params['reportdatestart_hour']) ? (int) $params['reportdatestart_hour'] : 0;
$reportdatestart_minute = isset($params['reportdatestart_minute']) ? (int) $params['reportdatestart_minute'] : 0;
$reportdateend_hour = isset($params['reportdateend_hour']) ? (int) $params['reportdateend_hour'] : 0;
$reportdateend_minute = isset($params['reportdateend_minute']) ? (int) $params['reportdateend_minute'] : 0;

$reportdatestart_hour = max(0, min(23, $reportdatestart_hour));
$reportdatestart_minute = max(0, min(59, $reportdatestart_minute));
$reportdateend_hour = max(0, min(23, $reportdateend_hour));
$reportdateend_minute = max(0, min(59, $reportdateend_minute));

$hours = array();
for ($i = 0; $i <= 23; $i++) {
	$hours[sprintf('%02d', $i)] = sprintf('%02d', $i);
}
$minutes = array();
for ($i = 0; $i <= 59; $i++) {
	$minutes[sprintf('%02d', $i)] = sprintf('%02d', $i);
}


?>

<script language="javascript">
$(document).ready(function () {
//change selectboxes to selectize mode to be searchable
$("select:not(.time-select)").find('option[value="1"]').attr('disabled','disabled').attr('value','');
$("select:not(.time-select)").select2();

// При повторной генерации отчёта очищаем предыдущий результат,
// чтобы новый HTML не "накладывался" поверх старого (при AJAX/partial reload).
$(document).on('submit', 'form.report-form', function () {
	$('.report-result').empty();
	// если где-то подключён DataTables, он может оборачивать таблицу — чистим и это
	$('.dataTables_wrapper').remove();
});
});
</script>

<br class="clear">
<div >
<?php echo Form::open('report/'.$report_name.'/generate', array('method' => 'get', 'class' => 'report-form')); ?>
  	<?php 
		
		echo Form::submit('button', __('button.makeReport')); 
	
		?>
    
 
			<br>
			<fieldset>
				<legend><?php echo __('Выданные пропуска'); ?></legend>
				 <table cellspacing="5" cellpadding="5">
                <tbody>
                <tr>
                    <th align="right" style="padding-right: 10px;">
                        <label for="reportdatestart"><?php echo __('report.datestart'); ?></label>
                    </th>
                    <td>
                        <div style="padding-bottom: 10px;">
							
							<input type="text" size="12" name="reportdatestart" id="carddatestart" value="<?php echo $reportdatestart;?>" />
							<span style="white-space: nowrap;">
								Время:
								<select name="reportdatestart_hour" id="reportdatestart_hour" class="time-select" title="Часы" aria-label="Часы">
									<?php foreach ($hours as $value => $label): ?>
										<option value="<?php echo $value;?>"<?php echo ((int) $value === $reportdatestart_hour ? ' selected="selected"' : '');?>><?php echo $label;?></option>
									<?php endforeach; ?>
								</select> :
								<select name="reportdatestart_minute" id="reportdatestart_minute" class="time-select" title="Минуты" aria-label="Минуты">
									<?php foreach ($minutes as $value => $label): ?>
										<option value="<?php echo $value;?>"<?php echo ((int) $value === $reportdatestart_minute ? ' selected="selected"' : '');?>><?php echo $label;?></option>
									<?php endforeach; ?>
								</select>
							</span>
							
                            <br>
                            <span class="error" id="error2" style="color: red; display: none;"><?php echo __('report.emptystarttime'); ?></span>
                        </div>
                    </td>
                </tr>

                <tr>
                    <th align="right" style="padding-right: 10px;">
                        <label for="reportdateend"><?php echo __('report.dateend'); ?></label>
                    </th>
                    <td>
                        <div style="padding-bottom: 10px;">
                           	<input type="text" size="12" name="reportdateend" id="carddateend" value="<?php echo $reportdateend;?>" />
							<span style="white-space: nowrap;">
								Время:
								<select name="reportdateend_hour" id="reportdateend_hour" class="time-select" title="Часы" aria-label="Часы">
									<?php foreach ($hours as $value => $label): ?>
										<option value="<?php echo $value;?>"<?php echo ((int) $value === $reportdateend_hour ? ' selected="selected"' : '');?>><?php echo $label;?></option>
									<?php endforeach; ?>
								</select> :
								<select name="reportdateend_minute" id="reportdateend_minute" class="time-select" title="Минуты" aria-label="Минуты">
									<?php foreach ($minutes as $value => $label): ?>
										<option value="<?php echo $value;?>"<?php echo ((int) $value === $reportdateend_minute ? ' selected="selected"' : '');?>><?php echo $label;?></option>
									<?php endforeach; ?>
								</select>
							</span>
							
							
                            <br>
                            <span class="error" id="error3" style="color: red; display: none;"><?php echo __('report.wrongendtime'); ?></span>
                        </div>
                    </td>
                </tr>


                </tbody>
            </table>
			

					
							

					
							
			</fieldset>				
			<?php 
			
	
				
		echo Form::close();
			?>
</div>
